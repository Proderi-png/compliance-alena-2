<?php

namespace App\Http\Controllers\User;

use App\Http\Requests\Profile\ProfileUpdateRequest;

use App\Http\Controllers\Controller;
use App\Models\ProfileModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('profile.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store()
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ProfileUpdateRequest $request)
    {
        Auth::user()->update($request->only('name', 'lastname'));

        if ($request->input('password')) {
            Auth::user()->update([
                'password' => bcrypt($request->input('password'))
            ]);
        }

        if ($request->hasFile('signature')) {
            $mimeToExt = ['image/png' => 'png', 'image/jpeg' => 'jpg'];
            $ext       = $mimeToExt[$request->file('signature')->getMimeType()] ?? 'jpg';
            $newPath = 'signatures/' . Auth::id() . '/signature.' . $ext;

            // Delete old file if it exists at a different path (e.g. extension changed)
            $existing = ProfileModel::where('user_id', Auth::id())->value('signature_path');
            if ($existing && $existing !== $newPath) {
                Storage::disk('public')->delete($existing);
            }

            $path = $request->file('signature')->storeAs(
                'signatures/' . Auth::id(),
                'signature.' . $ext,
                'public'
            );
            ProfileModel::updateOrCreate(
                ['user_id' => Auth::id()],
                ['signature_path' => $path]
            );
        } elseif ($request->boolean('remove_signature')) {
            $profile = ProfileModel::where('user_id', Auth::id())->first();
            if ($profile && $profile->signature_path) {
                Storage::disk('public')->delete($profile->signature_path);
                $profile->update(['signature_path' => null]);
            }
        }

        return redirect()->route('profile.index')->with('success', 'Perfil actualizado.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
