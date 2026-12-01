<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Post;
use App\Models\Pricing;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class AdminRecords
{
    public function __construct(private readonly UserFormCatalog $catalog) {}

    public function query(array $section): Builder
    {
        $query = $section['model']::query();

        if (isset($section['product_type'])) {
            $query->where('type', $section['product_type']);
        }

        return $query;
    }

    public function serialize(Model $record, array $fields): array
    {
        $data = ['id' => $record->getKey()];

        foreach (Arr::except($fields, ['password']) as $name => $field) {
            $data[$name] = match ($field['type']) {
                'translated' => array_replace(['fr' => null, 'en' => null], Arr::only($record->getTranslations($name), ['fr', 'en'])),
                'date' => $record->{$name}?->format('Y-m-d'),
                'datetime-local' => $record->{$name}?->format('Y-m-d\TH:i'),
                default => $record->{$name},
            };
        }

        if ($record instanceof Pricing) {
            $data['descriptions'] = $record->descriptions->map(
                fn (Model $description): array => $this->serialize($description, config('admin.description_fields')),
            )->all();
        }

        if ($record instanceof User && isset($fields['roles'])) {
            $data['roles'] = $record->roles->modelKeys();
        }

        return $data;
    }

    public function fields(string $section, bool $options = true): array
    {
        $fields = config('admin.sections.'.($section === 'account' ? 'user' : $section).'.fields');

        if ($section === 'account') {
            $fields = ['avatar_url' => $fields['avatar_url']] + Arr::except($fields, ['status']);
        }

        if ($section === 'user') {
            $fields['roles'] = ['type' => 'roles', 'required' => false];
        }

        if (! $options) {
            return $fields;
        }

        if (in_array($section, ['user', 'account'], true)) {
            $countries = $this->catalog->countries();
            $locale = app()->getLocale();
            $fields['country']['choices'] = array_map(fn (array $country): string => $country[$locale]['name'] ?? $country['en']['name'] ?? $country['code'], $countries);
            asort($fields['country']['choices'], SORT_NATURAL | SORT_FLAG_CASE);
            $fields['phone']['prefixes'] = array_column($countries, 'phone_code', 'code');
            $fields['currency']['choices'] = array_column($this->catalog->currencies(), 'name', 'code');
        }

        foreach ($fields as $name => &$field) {
            if ($field['type'] === 'relation') {
                $field['choices'] = match ($field['table']) {
                    'categories' => Category::query()->when(in_array($section, ['product', 'service'], true), fn (Builder $query) => $query->where('for_type', $section))
                        ->orderBy('id')->get()->mapWithKeys(fn (Category $category): array => [$category->id => $category->category_name]),
                    'products' => Product::query()->orderBy('id')->get()->mapWithKeys(fn (Product $product): array => [$product->id => $product->product_name]),
                    'posts' => Post::query()->orderBy('id')->get(['id', 'post_title'])->mapWithKeys(fn (Post $post): array => [$post->id => $post->post_title ?: '#'.$post->id]),
                    'users' => User::query()->orderBy('id')->get(['id', 'firstname', 'lastname', 'username'])
                        ->mapWithKeys(fn (User $user): array => [$user->id => trim($user->firstname.' '.$user->lastname) ?: ($user->username ?: '#'.$user->id)]),
                };
            }
        }

        if ($section === 'user') {
            $fields['roles']['choices'] = Role::query()->orderBy('id')->get()->mapWithKeys(
                fn (Role $role): array => [$role->id => $role->role_name],
            );
        }

        return $fields;
    }

    public function save(Request $request, string $section, Model $record): void
    {
        $fields = $this->fields($section, options: false);
        $rules = $this->rules($fields, record: $record);
        if ($record instanceof Pricing) {
            $rules['descriptions'] = ['required', 'array', 'min:1', 'max:100'];
            $rules['descriptions.*'] = ['required', 'array:id,description_title,description_content'];
            $rules['descriptions.*.id'] = ['nullable', 'integer', 'distinct', Rule::exists('pricing_descriptions', 'id')->where('pricing_id', $record->getKey())->whereNull('deleted_at')];
            $rules += $this->rules(config('admin.description_fields'), 'descriptions.*.');
        }

        if (in_array($section, ['product', 'service'], true)) {
            $rules['category_id'] = ['nullable', 'integer', Rule::exists('categories', 'id')->where('for_type', $section)->whereNull('deleted_at')];
        }

        if ($record instanceof User) {
            $this->prepareUserFields($request, $record, $rules);
        }

        $attributes = $request->validate($rules, [], __('admin.fields'));
        $uploads = [];

        try {
            foreach ($fields as $name => $field) {
                if ($request->hasFile($name)) {
                    $path = $request->file($name)->store('admin-images', 'local');
                    if ($path === false) {
                        throw new \RuntimeException('Unable to store the image.');
                    }
                    $uploads[] = $path;
                    $attributes[$name] = route('admin.media', ['file' => basename($path)], absolute: false);
                }
            }

            DB::transaction(function () use ($section, $record, $attributes, $request): void {
                $values = Arr::except($attributes, ['roles', 'descriptions']);
                if (empty($values['password'])) {
                    unset($values['password']);
                }

                if (in_array($section, ['product', 'service'], true)) {
                    $values['type'] = $section;
                }

                if ($record instanceof User && $request->user()->is($record)) {
                    unset($values['status']);
                }

                if ($record->exists) {
                    $record->newQuery()->whereKey($record->getKey())->lockForUpdate()->firstOrFail();
                }

                $record->fill($values)->save();

                if ($section === 'user' && ! $request->user()->is($record)) {
                    $record->roles()->sync($attributes['roles'] ?? []);
                }

                if ($record instanceof Pricing) {
                    $keep = [];
                    foreach ($attributes['descriptions'] as $description) {
                        $entry = isset($description['id'])
                            ? $record->descriptions()->findOrFail($description['id'])
                            : $record->descriptions()->make();
                        $entry->fill(Arr::except($description, ['id']))->save();
                        $keep[] = $entry->getKey();
                    }
                    $record->descriptions()->whereNotIn('id', $keep)->delete();
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($uploads);

            throw $exception;
        }
    }

    private function prepareUserFields(Request $request, User $user, array &$rules): void
    {
        $country = $request->input('country', $user->country);
        $countries = $request->has('country') || $request->filled('phone') ? $this->catalog->countries() : [];
        if ($request->has('country')) {
            $rules['country'][] = Rule::in([...array_keys($countries), $user->country]);
        }
        if ($request->has('currency')) {
            $rules['currency'][] = Rule::in([...array_keys($this->catalog->currencies()), $user->currency]);
        }

        $rules['username'][] = 'regex:/\A[a-zA-Z0-9]+\z/';
        $phone = $request->input('phone');
        if (! is_string($phone) || $phone === '' || ($phone === $user->phone && $country === $user->country)) {
            return;
        }

        $phone = UserFormCatalog::compactPhone($phone);
        $prefix = is_string($country) ? ($countries[$country]['phone_code'] ?? '') : '';
        if (preg_match('/\A[0-9]+\z/', $phone) && $prefix !== '') {
            if ($country === 'CD') {
                $phone = preg_replace('/\A0/', '', $phone);
            }
            $phone = $prefix.$phone;
        }

        $request->merge(['phone' => $phone]);
        $rules['phone'][] = 'regex:/\A\+[1-9][0-9]{3,14}\z/';
    }

    private function rules(array $fields, string $prefix = '', ?Model $record = null): array
    {
        $rules = [];
        foreach ($fields as $name => $field) {
            $key = $prefix.$name;
            $rules[$key] = match (true) {
                $field['required'] => ['required'],
                array_key_exists('default', $field) => ['sometimes', 'required'],
                default => ['nullable'],
            };

            $rules[$key] = array_merge($rules[$key], match ($field['type']) {
                'translated' => ['array:fr,en'],
                'checkbox' => ['boolean'],
                'select', 'radio' => [Rule::in($field['options'])],
                'roles' => ['array', 'max:100'],
                'relation' => ['integer', Rule::exists($field['table'], 'id')->whereNull('deleted_at')],
                'number' => isset($field['step']) ? ['numeric', 'decimal:0,2', 'between:'.(-$field['limit']).','.$field['limit']] : ['integer', 'between:-2147483648,2147483647'],
                'date' => ['date_format:Y-m-d'],
                'datetime-local' => ['date_format:Y-m-d\TH:i'],
                'email' => ['email', 'max:255'],
                'password' => ['string', 'min:8', 'max:72'],
                'file', 'crop' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=6000,max_height=6000'],
                'color' => ['regex:/^#[a-fA-F0-9]{6}$/'],
                default => ['string', 'max:'.($field['max'] ?? 60000)],
            });

            if ($field['type'] === 'translated') {
                foreach (['fr' => 'en', 'en' => 'fr'] as $locale => $other) {
                    $rules[$key.'.'.$locale] = [$field['required'] ? 'required' : 'required_with:'.$key.'.'.$other, 'nullable', 'string', 'max:20000'];
                }
            }

            if ($field['type'] === 'roles') {
                $rules[$key.'.*'] = ['integer', 'distinct', Rule::exists('roles', 'id')->whereNull('deleted_at')];
            }

            if ($record instanceof User && in_array($name, ['email', 'username', 'phone'], true)) {
                $rules[$key][] = Rule::unique('users', $name)->ignore($record);
            }
        }

        return $rules;
    }
}
