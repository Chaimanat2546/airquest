<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\RegionsModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{

    public function index()
    {
        $regions = RegionsModel::all();
        return view('admin.manager-regis', compact('regions'));
    }
    public function toggleLock($id)
{
    $manager = user::find($id);
    if ($manager) {
        $manager->u_status = !$manager->u_status;
        $manager->save();
        return response()->json(['status' => 'success']);
    }
    return response()->json(['status' => 'error'], 404);
}

    public function manageManager()
    {
        $managers = User::where('u_role_id', 'M')->with('region')->get();
        return view('admin.manage-manager', compact('managers'));
    }

    public function searchManager(Request $request)
    {
        $search = $request->get('search');
        $managers = User::where('u_role_id', 'M')
                        ->where('u_name', 'like', '%'.$search.'%')
                        ->with('region')
                        ->get();
        return response()->json($managers);
    }


    public function insertManager(Request $request)
    {
        $request->validate([
            'u_name' => 'required',
            'region' => 'required',
            'password' => 'required',
        ]);
        $pass_admin = $request->password;
        if (Hash::check($pass_admin, Auth::user()->password)){
            $prefix = "MG";
            $last_manager = User::where('u_role_id', 'M')->latest()->first();
            if ($last_manager) {
                $last_username = $last_manager->u_username;
                $without_prefix = substr($last_username, 2, 5);
                $integer_value = intval($without_prefix);
                $integer_value++;
                $formatted_value = sprintf("%05d", $integer_value);
            } else {
                $formatted_value = sprintf("%05d", 1);
            }
            $manager_username = $prefix . $formatted_value;
            $rg_id =  $request->region;

            $user = new User();
            $user->u_name = $request->u_name;
            $user->u_role_id = 'M';
            $user->u_points = 0;
            $user->rg_id = $rg_id;
            $user->u_username = $manager_username;
            $manager_password = $this->generatePasswordManager();
            $user->password = Hash::make($manager_password);

            $user->save();
            $regionName = RegionsModel::where("rg_id", $rg_id)->value('rg_name');
            $username = $user->u_name;

            return redirect('admin/create-manager/result')
                ->with('name', $username)
                ->with('success', true)
                ->with('regionName', $regionName)
                ->with('manager_username', $manager_username)
                ->with('manager_pass', $manager_password);
        } else {
            return redirect()->back()->with('error', 'รหัสผ่านไม่ถูกต้อง');
        }
    }

    public function registerResult()
    {
        return view('admin.regis-result');
    }

    public function generatePasswordManager($length = 6)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    public function region()
    {
        return $this->belongsTo(RegionsModel::class, 'rg_id', 'rg_id');
    }
    public function showManagerDetails($id)
    {
        $manager = User::with('region')->findOrFail($id);
        $regions = RegionsModel::all();
        return view('admin.manager-details', compact('manager', 'regions'));
    }

    public function updateManagerDetails(Request $request, $id)
    {
        $request->validate([
            'u_name' => 'required|string|max:255',
            'rg_id' => 'required|exists:aq_regions,rg_id',
            'password' => 'nullable|string|min:6',
        ]);

        $manager = User::findOrFail($id);
        $manager->u_name = $request->u_name;
        $manager->rg_id = $request->rg_id;

        if ($request->filled('password')) {
            $manager->password = Hash::make($request->password);
        }

        $manager->save();

        return response()->json(['message' => 'บันทึกข้อมูลเรียบร้อยแล้ว'])->redirect('/airquest/admin');
    }

    public function admin()
    {
        // หน้า admin.admin
        return view('admin.admin');
    }

}
