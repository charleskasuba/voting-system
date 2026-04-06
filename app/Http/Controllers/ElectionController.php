<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Position;
use App\Models\Candidate;
use App\Models\Vote;
use App\Models\VoterRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ElectionController extends Controller
{
    public function index()
    {
        $elections = Election::where('status', 'active')
            ->where('is_public', true)
            ->orWhere('status', 'upcoming')
            ->get();
        return response()->json($elections);
    }

    public function adminIndex()
    {
        return response()->json(Election::with('positions.candidates')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_public' => 'boolean',
            'access_code' => 'nullable|string',
        ]);

        $election = Election::create($request->all());
        return response()->json($election, 201);
    }

    public function show(Election $election)
    {
        return response()->json($election->load('positions.candidates.user'));
    }

    public function update(Request $request, Election $election)
    {
        $election->update($request->all());
        return response()->json($election);
    }

    public function destroy(Election $election)
    {
        $election->delete();
        return response()->json(['message' => 'Election deleted']);
    }

    public function publish(Election $election)
    {
        $election->update(['status' => 'active']);
        return response()->json($election);
    }

    public function results(Election $election)
    {
        $results = $election->load(['positions.candidates.user', 'positions.candidates.votes']);
        return response()->json($results);
    }

    public function registerVoter(Request $request, Election $election)
    {
        $user = $request->user();
        
        $existing = VoterRegistration::where('election_id', $election->id)
            ->where('user_id', $user->id)->first();
        
        if ($existing) {
            return response()->json(['message' => 'Already registered'], 400);
        }

        VoterRegistration::create([
            'election_id' => $election->id,
            'user_id' => $user->id,
        ]);

        return response()->json(['message' => 'Registered successfully']);
    }

    public function vote(Request $request, Election $election)
    {
        $request->validate([
            'votes' => 'required|array',
            'votes.*.candidate_id' => 'required|exists:candidates,id',
            'votes.*.position_id' => 'required|exists:positions,id',
        ]);

        $user = $request->user();
        $registration = VoterRegistration::where('election_id', $election->id)
            ->where('user_id', $user->id)->first();

        if (!$registration) {
            return response()->json(['message' => 'Not registered for this election'], 403);
        }

        if ($registration->has_voted) {
            return response()->json(['message' => 'Already voted'], 403);
        }

        foreach ($request->votes as $voteData) {
            $candidate = Candidate::findOrFail($voteData['candidate_id']);
            $candidate->increment('votes_count');

            Vote::create([
                'user_id' => $user->id,
                'candidate_id' => $voteData['candidate_id'],
                'election_id' => $election->id,
                'position_id' => $voteData['position_id'],
                'ip_address' => $request->ip(),
                'device_info' => $request->userAgent(),
            ]);
        }

        $registration->update(['has_voted' => true]);
        return response()->json(['message' => 'Vote recorded successfully']);
    }

    public function hasVoted(Request $request, Election $election)
    {
        $user = $request->user();
        $registration = VoterRegistration::where('election_id', $election->id)
            ->where('user_id', $user->id)->first();
        
        return response()->json(['has_voted' => $registration ? $registration->has_voted : false]);
    }
}
