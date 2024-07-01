<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\StoreRedeemedModel;
use App\Models\RegionsModel;
use App\Models\CheckpointListModel as CLM;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Crypt;

class ManagerController extends Controller
{
    public function checkpointQrCodeGenerator($lat, $long)
    {
        $string = 'http://localhost:8000/tourist/instruction/' . $lat . '/' . $long;
        $qr_code = QrCode::size(250)
            ->format('png')
            ->style('dot')
            ->eye('circle')
            ->margin(1)
            ->eyeColor(0, 204, 167, 26, 204, 167, 26)
            ->eyeColor(1, 204, 167, 26, 204, 167, 26)
            ->eyeColor(2, 204, 167, 26, 204, 167, 26)
            ->generate($string);
        return $qr_code;
    }
    public function insertCheckpoint(Request $request)
    {
        $request->validate([
            'cl_name' => 'required',
            'cl_lat' => 'required|numeric',
            'cl_long' => 'required|numeric',
            'upload-image' => 'required',
            'password' => 'required',
        ], [
            'cl_name.required' => 'กรุณากรอกชื่อ',
            'cl_lat.required' => 'กรุณากรอกละติจูด',
            'cl_lat.numeric' => 'ละติจูด และ ลองจิจูดต้องเป็นตัวเลข',
            'cl_long.required' => 'กรุณากรอกลองจิจูด',
            'cl_long.numeric' => 'ละติจูด และ ลองจิจูดต้องเป็นตัวเลข',
            'upload-image.required' => 'กรุณาอัพโหลดรูปภาพ',
            'password.required' => 'กรุณากรอกรหัสผ่าน',
        ]);

        $pass_manager = $request->password;
        $lat = $request->cl_lat;
        $long = $request->cl_long;
        $user_id = Auth::user()->u_id;
        $rg_id = Auth::user()->rg_id;
        if (Hash::check($pass_manager, Auth::user()->password)) {
            if ((!CLM::where('cl_lat', $lat)->where('cl_long', $long)->exists())) {
                if ($request->hasFile('upload-image')) {
                    $image = $request->file('upload-image');
                    $path = public_path() . '/checkpoints/img/' . $lat . '/' . $long . '/';
                    $filename = time() . '.' . 'lat.' . $lat . '.' . 'long.' . $long . '.' . 'u.' . $user_id . '.' . $image->getClientOriginalExtension();
                    $image->move($path, $filename);
                    $image_path = '/checkpoints/img/' . $lat . '/' . $long . '/' . $filename;
                    $checkpoint = new CLM();
                    $checkpoint->cl_name = $request->cl_name;
                    $checkpoint->cl_lat = $lat;
                    $checkpoint->cl_long = $long;
                    $checkpoint->cl_template_image = $image_path;
                    $checkpoint->rg_id = $rg_id;
                    $checkpoint->save();
                    $qr_code = $this->checkpointQrCodeGenerator($lat, $long);
                    return redirect()->route('create-checkpoint-result')
                        ->with('Qr', $qr_code)
                        ->with('success', true)
                        ->with('checkpoint_name', $request->cl_name)
                        ->with('lat', $lat)
                        ->with('long', $long)
                        ->with('image_path', $image_path);
                } else {
                    return redirect()->back()->with('error', 'มีบางอย่างผิดพลาด กรุณาตรวจสอบไฟล์ภาพ');
                }
            } else {
                return redirect()->back()->with('error', 'มีจุดเช็คอินนี้อยู่ในระบบแล้ว');
            }
        } else {
            return redirect()->back()->with('error', 'รหัสผ่านไม่ถูกต้อง');
        }
    }

    public function messages(): array
    {
        return [
            'cl_lat.numeric' => 'ละติจูดต้องเป็นตัวเลข',
            'cl_long.numeric' => 'ละติจูดต้องเป็นตัวเลข',
        ];
    }
    public function insertStore(Request $request)
    {
        $request->validate([
            'u_name' => 'required',
            'password' => 'required',
        ]);
        $pass_manager = $request->password;
        if (Hash::check($pass_manager, Auth::user()->password)) {
            $prefix = "ST";
            $last_user_store = User::where('u_role_id', 'S')->latest()->first();
            if ($last_user_store) {
                $last_username = $last_user_store->u_username;
                $without_prefix = substr($last_username, 2, 5);
                $integer_value = intval($without_prefix);
                $integer_value++;
                $formatted_value = sprintf("%05d", $integer_value);
            } else {
                $formatted_value = sprintf("%05d", 1);
            }
            $store_user = $prefix . $formatted_value;
            $rg_id =  Auth::user()->rg_id;


            $user = new User();
            $user->u_name = $request->u_name;
            $user->u_role_id = 'S';
            $user->u_points = 0;
            $user->rg_id = $rg_id;
            $user->u_username = $store_user;
            $store_password = $this->generatePasswordManager();
            $user->password = Hash::make($store_password);

            $user->save();
            $username = $user->u_name;
            $store_username = $user->u_username;
            $store_pass_random = $store_password;
            $store_status = $user->u_status;


            return redirect('/manager/create_store/result')
                ->with('name', $username)
                ->with('success', true)
                ->with('manager_username', $store_username)
                ->with('store_status', $store_status)
                ->with('manager_pass', $store_pass_random);
        } else {
            return redirect()->back()->with('error', 'รหัสผ่านไม่ถูกต้อง');
        }
    }
    public function toggleLock($id)
    {
        $store = user::find($id);
        if ($store) {
            $store->u_status = !$store->u_status;
            $store->save();
            return response()->json(['status' => 'success']);
        }
        return response()->json(['status' => 'error'], 404);
    }
    public function registerResult()
    {
        return view('manager.show_create_store');
    }
    public function registerCheckpointResult()
    {
        return view('manager.result-create-checkpoint');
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
    public function showStoreList()
    {
        return redirect('/manager/store-list/result');
    }
    public function storeListResult(Request $request)
    {
        $query = User::where('u_role_id', 'S');

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('u_name', 'LIKE', "%{$search}%");
        }

        $userStore = $query->get();


        return view('manager.store_list', compact('userStore'));
    }
    public function editStore(Request $request)
    {
        $storeId = $request->input('store_id');
        $store = User::findOrFail($storeId);
        $hashedPassword = Auth::user()->password;
        // $oldPassword = Crypt::decryptString($hashedPassword);

        return view('manager.edit_store_detail', compact('store'));
    }
    public function updateStore(Request $request, $id)
    {
        $store = User::findOrFail($id);
        if ($request->has('password')) {
            $store->password = Hash::make($request->input('password'));
        }
        if ($request->has('point')) {
            $store->u_points = $request->input('point');
        }
        $store->u_name = $request->input('name');
        $store->save();
        return redirect('/manager/store-list')->with('success', 'อัปเดตรายละเอียดร้านค้าเรียบร้อยแล้ว');
    }

    public function storeHistory($id)
    {
        $store = User::findOrFail($id);
        $storeHistory = StoreRedeemedModel::where('u_id_store', $id)->get();

        return view('manager.manager_history', compact('store', 'storeHistory'));
    }
}
