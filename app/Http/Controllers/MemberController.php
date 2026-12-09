<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Services\IPerformClient;

class MemberController extends Controller
{
    public function index()
    {
        return view('members.index', ['members' => Member::orderByDesc('active')->orderBy('name')->get()]);
    }

    /** Copy the staff list from iPerform. People who are no longer there are switched off, not deleted. */
    public function sync(IPerformClient $client)
    {
        try {
            $staff = $client->staff();
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        $ids = [];
        foreach ($staff as $s) {
            $ids[] = $s['id'];
            Member::updateOrCreate(
                ['iperform_user_id' => $s['id']],
                [
                    'name'        => $s['name'],
                    'username'    => $s['username'] ?? null,
                    'department'  => $s['department'] ?? null,
                    'designation' => $s['designation'] ?? null,
                    'active'      => true,
                ]
            );
        }
        Member::whereNotIn('iperform_user_id', $ids)->update(['active' => false]);

        return back()->with('success', count($staff) . ' staff synced from iPerform.');
    }
}
