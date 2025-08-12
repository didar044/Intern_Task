<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\ProfileRequest;
use App\Models\Profile\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
   
    public function index()
    {
        $profiles=Profile::with('user')->latest()->paginate(5);
        return view('profile.index',compact('profiles'));
    }

    
    public function create()
    {
       return view('profile.create');
    }

    
    public function store(ProfileRequest $request)
    {
        $validated=$request->validated();
         $validated['user_id']=auth()->id();
        if($request->hasFile('profile_image')){
            $pro_im=time().'.'. $request->profile_image->extension();
            $request->profile_image->move(public_path('storage/profiles'),$pro_im);
            $validated['profile_image']='storage/profiles/'. $pro_im;
        }
       $profile= Profile::create($validated);
        \Log::info('Profile created:', ['profile' => $profile]);
        return redirect('profiles')->with('success','Profile Submited Successfully');
    }

    
    public function show(string $id)
    {
        $profile=Profile::with('user')->findOrFail($id);
        return view('profile.show',compact('profile'));
    }

   
    public function edit(string $id)
    {
        
    }

   
    public function update(Request $request, string $id)
    {
        
    }

  
   public function destroy(string $id)
        {
            $profile = Profile::findOrFail($id);
            if ($profile->profile_image && file_exists(public_path($profile->profile_image))) {
                unlink(public_path($profile->profile_image));
            }
            $profile->delete();
            return redirect()->back()->with('success', 'Profile deleted successfully.');
        }
}
