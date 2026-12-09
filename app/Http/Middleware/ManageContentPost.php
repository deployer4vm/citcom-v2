<?php

namespace App\Http\Middleware;

use App\Models\Content\ContentSection;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ManageContentPost
{
    public function handle(Request $request, Closure $next, ?string $action = null): Response
    {
        $user = $request->user();
        $electionsOnly = $user->can('elections') && !$user->hasBackendRole();
        if (!$electionsOnly && $user->can('content') && $user->can('content_section') && $user->can('content_post')
            && ($action === null || $user->can($action))) {
            return $next($request);
        }

        abort_unless($user->can('elections'), 403);
        abort_unless(ContentSection::whereKey($request->route('sectionId'))->where('election_enabled', true)->exists(), 404);

        $request->attributes->set('managingElectionCandidates', true);

        return $next($request);
    }
}
