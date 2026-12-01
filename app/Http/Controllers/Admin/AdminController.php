<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\Notification;
use App\Models\Product;
use App\Models\User;
use App\Support\AdminRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController
{
    public function __construct(private readonly AdminRecords $records) {}

    public function dashboard(): View
    {
        $groups = [];
        foreach (['payment' => 15, 'product' => 5, 'user' => 5] as $section => $limit) {
            $settings = config('admin.sections.'.$section);
            $fields = array_intersect_key($this->records->fields($section, options: false), array_flip($settings['columns']));
            $query = $this->records->query($settings)->latest('id');
            $items = $section === 'payment' ? $query->paginate($limit) : $query->limit($limit)->get();
            $groups[] = [
                'section' => $section,
                'columns' => $settings['columns'],
                'fields' => $fields,
                'rows' => $items->map(fn (Model $model): array => $this->records->serialize($model, $fields))->all(),
                'pagination' => $items instanceof LengthAwarePaginator ? $this->pagination($items) : null,
            ];
        }

        return $this->page('dashboard', [
            'counts' => [
                'category' => Category::count(),
                'product' => Product::where('type', 'product')->count(),
                'user' => User::count(),
            ],
            'groups' => $groups,
        ]);
    }

    public function notifications(Request $request): View
    {
        $notifications = Notification::query()->where('to_user_id', $request->user()->getKey())
            ->with(['fromUser', 'product', 'post', 'payment'])->latest('id')->paginate(20);

        return $this->page('notifications', [
            'rows' => $notifications->map(function (Notification $notification): array {
                $product = $notification->product;
                $target = match ($notification->type) {
                    'post_sent' => $notification->post ? ['post', $notification->post_id] : null,
                    'payment_pending', 'payment_successful', 'payment_failed' => $notification->payment ? ['payment', $notification->payment_id] : null,
                    default => $product ? [$product->type, $product->id] : ($notification->post ? ['post', $notification->post_id] : null),
                };

                return [
                    'id' => $notification->id,
                    'message' => __('admin.notification.'.($notification->type ?? 'unknown'), [
                        'user' => trim($notification->fromUser?->firstname.' '.$notification->fromUser?->lastname) ?: __('admin.unknown_user'),
                        'item' => __('admin.enums.'.($product?->type ?? 'product')),
                        'name' => $product?->product_name ?? '',
                    ]),
                    'url' => $target ? route('admin.index', ['section' => $target[0], 'record' => $target[1]]) : null,
                    'date' => $notification->created_at?->format('Y-m-d H:i'),
                    'read' => $notification->is_read,
                ];
            })->all(),
            'pagination' => $this->pagination($notifications),
        ]);
    }

    public function account(Request $request): View
    {
        $fields = $this->records->fields('account');

        return $this->page('account', [
            'fields' => $fields,
            'selected' => $this->records->serialize($request->user(), $fields),
        ]);
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        $this->records->save($request, 'account', $request->user());

        return redirect()->route('admin.account')->with('status', __('admin.saved'));
    }

    public function index(Request $request, string $section, ?int $record = null): View
    {
        $settings = config('admin.sections.'.$section);
        $fields = $this->records->fields($section);
        $query = $this->records->query($settings);
        if ($section === 'pricing') {
            $query->with('descriptions');
        }
        if ($section === 'user') {
            $query->with('roles');
        }

        $selected = $record === null ? null : (clone $query)->findOrFail($record);

        $filter = $settings['filter'] ?? null;
        if ($filter && in_array($request->query($filter), $fields[$filter]['options'], true)) {
            $query->where($filter, $request->query($filter));
        }
        if ($section === 'user' && $request->integer('role') > 0) {
            $query->whereHas('roles', fn (Builder $roles) => $roles->whereKey($request->integer('role')));
        }

        $items = $query->latest('id')->paginate(20)->withQueryString()->withPath(route('admin.index', ['section' => $section]));

        return $this->page($section, [
            'fields' => $fields,
            'columns' => $settings['columns'],
            'descriptionFields' => $section === 'pricing' ? config('admin.description_fields') : [],
            'filter' => $filter,
            'filters' => $request->only(array_filter([$filter, 'role'])),
            'rows' => $items->map(fn (Model $model): array => $this->records->serialize($model, $fields))->all(),
            'selected' => $selected ? $this->records->serialize($selected, $fields) : null,
            'pagination' => $this->pagination($items),
            'readOnly' => $section === 'payment',
        ]);
    }

    public function store(Request $request, string $section): RedirectResponse
    {
        $model = config('admin.sections.'.$section.'.model');
        $this->records->save($request, $section, new $model);

        return $this->saved($section);
    }

    public function update(Request $request, string $section, int $record): RedirectResponse
    {
        $item = $this->records->query(config('admin.sections.'.$section))->findOrFail($record);
        $this->records->save($request, $section, $item);

        return $this->saved($section);
    }

    public function destroy(Request $request, string $section, int $record): RedirectResponse
    {
        $item = $this->records->query(config('admin.sections.'.$section))->findOrFail($record);
        abort_if($request->user()->is($item), 403);
        $item->delete();

        return $this->saved($section);
    }

    public function media(string $file): StreamedResponse
    {
        $path = 'admin-images/'.$file;
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, headers: ['X-Content-Type-Options' => 'nosniff']);
    }

    private function page(string $section, array $data): View
    {
        return view('admin.panel', ['section' => $section, 'data' => $data]);
    }

    private function saved(string $section): RedirectResponse
    {
        return redirect()->route('admin.index', ['section' => $section])->with('status', __('admin.saved'));
    }

    private function pagination(LengthAwarePaginator $pages): array
    {
        return [
            'previous' => $pages->previousPageUrl(),
            'next' => $pages->nextPageUrl(),
            'current' => $pages->currentPage(),
            'last' => $pages->lastPage(),
        ];
    }
}
