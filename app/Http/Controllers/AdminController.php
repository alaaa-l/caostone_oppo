<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use App\Models\Member;
use App\Models\Post;

class AdminController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        // Get all members and posts to display in admin dashboard
        $members = Member::latest()->with('user')->get();
        $posts = Post::latest()->with('postType', 'member', 'fundings')->get();

        return view('admin.dashboard', compact('members', 'posts'));
    }

    /**
     * Store a new member
     */
    public function storeMember(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id', // the user to assign as member
            'gender' => 'nullable|in:male,female',
            'date_of_birth' => 'nullable|date',
            'phone' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:100',
            'occupation' => 'nullable|in:student,employed,unemployed,freelancer,small_business,other',
        ]);

        Member::create([
            'id' => $request->user_id, // admin assigns user as member
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'phone' => $request->phone,
            'location' => $request->location,
            'occupation' => $request->occupation,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Member created successfully.');
    }

    /**
     * Update a member
     */
    public function updateMember(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        $request->validate([
            'gender' => 'nullable|in:male,female',
            'date_of_birth' => 'nullable|date',
            'phone' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:100',
            'occupation' => 'nullable|in:student,employed,unemployed,freelancer,small_business,other',
        ]);

        $member->update([
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'phone' => $request->phone,
            'location' => $request->location,
            'occupation' => $request->occupation,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Member updated successfully.');
    }

    /**
     * Delete a member
     */
    public function deleteMember($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Member deleted successfully.');
    }

    /**
     * Store a new post
     */
    public function storePost(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:members,id',
            'post_type_id' => 'required|exists:post_types,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'amount_requested' => 'required|numeric|min:1',
        ]);

        Post::create([
            'user_id' => $request->user_id,
            'post_type_id' => $request->post_type_id,
            'title' => $request->title,
            'description' => $request->description,
            'amount_requested' => $request->amount_requested,
            'amount_funded' => 0,
            'status' => 'open',
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Post created successfully.');
    }

    /**
     * Update a post
     */
    public function updatePost(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'post_type_id' => 'required|exists:post_types,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'amount_requested' => 'required|numeric|min:1',
            'status' => 'nullable|in:open,funded,closed', // optional status change
        ]);

        $post->update([
            'post_type_id' => $request->post_type_id,
            'title' => $request->title,
            'description' => $request->description,
            'amount_requested' => $request->amount_requested,
            'status' => $request->status ?? $post->status,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Post updated successfully.');
    }

    /**
     * Delete a post
     */
    public function deletePost($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Post deleted successfully.');
    }
}
