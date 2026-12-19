<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InvitationTemplate;
use App\Support\DgSerializer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TemplateController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $isAdmin = $request->user('sanctum')?->isAdmin() === true;
        $includeInactive = $request->query('all') === '1' && $isAdmin;

        $query = InvitationTemplate::query()->withCount('events')->orderBy('id');
        if (! $includeInactive) {
            $query->where('is_active', true);
        }

        return response()->json([
            'templates' => $query->get()->map(fn ($t) => DgSerializer::template($t))->values(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $name = trim((string) $request->input('name', ''));
        if (! $name) {
            return response()->json(['message' => 'Template name is required.'], 400);
        }

        $layoutKey = (string) ($request->input('layoutKey') ?? $request->input('layout_key', 'khmer-royal'));
        $uiConfig = $request->input('uiConfig') ?? $request->input('ui_config') ?? [];
        $isActive = $request->has('isActive') ? (bool) $request->input('isActive') : (bool) $request->input('is_active', true);

        $baseSlug = Str::slug($name) ?: 'template';

        $template = InvitationTemplate::create([
            'name' => $name,
            'slug' => $baseSlug.'-'.Str::lower(Str::random(4)),
            'category' => (string) $request->input('category', 'Wedding'),
            'layout_key' => in_array($layoutKey, ['khmer-royal', 'modern-minimal', 'romantic-floral'], true) ? $layoutKey : 'khmer-royal',
            'description' => (string) $request->input('description', ''),
            'ui_config' => is_array($uiConfig) ? $uiConfig : [],
            'is_active' => $isActive,
        ]);

        return response()->json(['template' => DgSerializer::template($template)], 201);
    }

    public function update(Request $request, InvitationTemplate $template): JsonResponse
    {
        $updates = [];
        if ($request->has('name')) {
            $name = trim((string) $request->input('name'));
            if (! $name) {
                return response()->json(['message' => 'Template name cannot be empty.'], 400);
            }
            $updates['name'] = $name;
        }
        if ($request->has('category')) {
            $updates['category'] = (string) $request->input('category');
        }
        if ($request->has('layoutKey') || $request->has('layout_key')) {
            $updates['layout_key'] = (string) ($request->input('layoutKey') ?? $request->input('layout_key'));
        }
        if ($request->has('description')) {
            $updates['description'] = (string) $request->input('description');
        }
        if ($request->has('uiConfig') || $request->has('ui_config')) {
            $updates['ui_config'] = $request->input('uiConfig') ?? $request->input('ui_config');
        }
        if ($request->has('isActive') || $request->has('is_active')) {
            $updates['is_active'] = (bool) ($request->has('isActive') ? $request->input('isActive') : $request->input('is_active'));
        }

        $template->update($updates);

        return response()->json(['template' => DgSerializer::template($template->fresh())]);
    }

    public function destroy(InvitationTemplate $template): JsonResponse
    {
        if ($template->events()->exists()) {
            $template->update(['is_active' => false]);
            $template->delete();

            return response()->json([
                'archived' => true,
                'message' => 'Template is used by active events and has been safely archived.',
            ]);
        }

        $template->forceDelete();

        return response()->json(['deleted' => true]);
    }
}
