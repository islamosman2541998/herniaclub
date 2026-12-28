<?php

namespace App\Http\Controllers\Admin;

use App\Models\Message;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Messages sent from the contact form. */
class MessageController extends CrudController
{
    protected string $model = Message::class;

    protected string $name = 'messages';

    protected string $icon = 'bi-envelope-paper';

    protected array $searchable = ['name', 'email', 'phone', 'message'];

    protected array $toggles = [];

    protected bool $canCreate = false;

    protected function statuses(): array
    {
        return collect(Message::STATUSES)->mapWithKeys(fn ($s) => [$s => __("admin.message_statuses.$s")])->all();
    }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => __('admin.f.name'), 'sortable' => true, 'link' => true],
            ['key' => 'phone', 'label' => __('admin.f.phone'), 'type' => 'phone'],
            ['key' => 'email', 'label' => __('admin.f.email')],
            ['key' => 'message', 'label' => __('admin.f.message'), 'limit' => 70],
            ['key' => 'status', 'label' => __('admin.f.status'), 'type' => 'status', 'options' => $this->statuses(), 'sortable' => true],
            ['key' => 'created_at', 'label' => __('admin.f.created_at'), 'type' => 'datetime', 'sortable' => true],
        ];
    }

    protected function exportColumns(): array
    {
        return array_merge(parent::exportColumns(), [
            ['key' => 'admin_notes', 'label' => __('admin.f.admin_notes')],
            ['key' => 'source_url', 'label' => __('admin.f.source_url')],
            ['key' => 'locale', 'label' => __('admin.f.locale')],
            ['key' => 'ip', 'label' => 'IP'],
        ]);
    }

    protected function filters(): array
    {
        return [
            ['name' => 'status', 'label' => __('admin.f.status'), 'options' => $this->statuses()],
            ['name' => 'created_at', 'type' => 'date_range', 'label' => __('admin.f.created_at')],
        ];
    }

    protected function bulkActions(): array
    {
        return collect($this->statuses())->mapWithKeys(fn ($label, $s) => ["status:$s" => __('admin.mark_as', ['status' => $label])])->all();
    }

    protected function bulkCustom(Model $item, string $action): bool
    {
        if (str_starts_with($action, 'status:') && in_array($status = substr($action, 7), Message::STATUSES, true)) {
            $item->update(['status' => $status]);

            return true;
        }

        return false;
    }

    /** Opening a new message marks it as read. */
    public function edit(int $id)
    {
        $item = $this->find($id);
        if ($item->status === 'new') {
            $item->update(['status' => 'read']);
        }

        return $this->form($item);
    }

    protected function fields(?Model $item): array
    {
        return [
            ['name' => 'name', 'type' => 'text', 'required' => true, 'col' => 6],
            ['name' => 'phone', 'type' => 'text', 'col' => 6, 'dir' => 'ltr'],
            ['name' => 'email', 'type' => 'email', 'col' => 12, 'dir' => 'ltr'],
            ['name' => 'message', 'type' => 'textarea', 'rows' => 6, 'required' => true],
            ['name' => 'admin_notes', 'type' => 'textarea', 'rows' => 4, 'help' => __('admin.help.admin_notes')],
            ['name' => 'status', 'type' => 'select', 'side' => true, 'options' => $this->statuses(), 'default' => 'new', 'placeholder' => false],
            ['name' => 'reply', 'type' => 'info', 'side' => true, 'virtual' => true, 'value' => fn ($m) => $m ? $this->details($m) : null],
        ];
    }

    protected function details(Message $m): array
    {
        return array_filter([
            __('admin.f.created_at') => $m->created_at?->format('Y-m-d H:i'),
            __('admin.f.locale') => strtoupper($m->locale),
            __('admin.f.source_url') => $m->source_url,
            __('admin.reply_by_email') => $m->email ? 'mailto:'.$m->email : null,
            'IP' => $m->ip,
        ]);
    }

    protected function rules(?Model $item): array
    {
        return [
            'name' => 'required|string|max:191',
            'phone' => 'nullable|string|max:40',
            'email' => 'nullable|email|max:191',
            'message' => 'required|string|max:5000',
            'admin_notes' => 'nullable|string|max:5000',
            'status' => 'required|in:'.implode(',', Message::STATUSES),
        ];
    }

    /** Quick status change from the list. */
    public function status(Request $request, int $id)
    {
        $request->validate(['status' => 'required|in:'.implode(',', Message::STATUSES)]);
        $item = $this->find($id);
        $item->update(['status' => $request->input('status')]);

        return response()->json(['ok' => true, 'message' => __('admin.status_changed'), 'color' => $item->statusColor()]);
    }

    protected function frontUrl(Model $item): ?string
    {
        return null;
    }
}
