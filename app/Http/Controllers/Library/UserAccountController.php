<?php

namespace App\Http\Controllers\Library;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\LibraryOffices;
use App\Models\AgencyProfileModel;
use App\Http\Controllers\UserLogsController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\InviteConfirmation;
use Illuminate\Support\Facades\Session;

class UserAccountController extends Controller
{
    //Get List of Users
    
    public function getUsers(Request $request)
    {
        try{

            $page = $request->input('page', 1); 
            $perPage = $request->input('per_page', 100); 
            $orderByColumn = $request->input('column', 'usr.usr_id'); 
            $orderDirection = $request->input('direction', 'ASC'); 
            $searchString = $request->input('search', ''); 
    
            $query = DB::table('tblusers AS usr')
                ->select('usr.*', 'agn.agn_code', 'agn.agn_name', 'ofc.ofc_code', 'ofc.ofc_name', 'role.role_name')
                ->join('tbluser_roles AS role', 'role.role_id', '=', 'usr.usr_level')
                ->leftJoin('tbldost_agencies AS agn', 'usr.usr_agn_id', '=', 'agn.agn_id')
                ->leftJoin('tbldost_agency_offices AS ofc', 'usr.usr_ofc_id', '=', 'ofc.ofc_id');
    
            // Apply search filter if searchString is provided
            if (!empty($searchString)) {
                $query->where(function($q) use ($searchString) {
                    $q->where('agn.agn_code', 'LIKE', "%{$searchString}%")
                    ->orWhere('agn.agn_name', 'LIKE', "%{$searchString}%")
                    ->orWhere('ofc.ofc_code', 'LIKE', "%{$searchString}%")
                    ->orWhere('ofc.ofc_name', 'LIKE', "%{$searchString}%")
                    ->orWhere('role.role_name', 'LIKE', "%{$searchString}%")
                    ->orWhere('usr.email', 'LIKE', "%{$searchString}%")
                    ->orWhere('usr.usr_fname', 'LIKE', "%{$searchString}%")
                    ->orWhere('usr.usr_lname', 'LIKE', "%{$searchString}%")
                    ->orWhere('usr.usr_mname', 'LIKE', "%{$searchString}%")
                    ->orWhere('usr.usr_sfx', 'LIKE', "%{$searchString}%");
                });
            }
    
            // Set user account list if User is Agency Focal Person
            if(auth()->user()->usr_level === 3){
                $query->where('usr.usr_agn_id', auth()->user()->usr_agn_id)
                    ->where('usr.usr_level', '=', 4);
                    // ->orWhere(function($q) {
                    //     $q->where('usr.usr_agn_id', auth()->user()->usr_agn_id)
                    //         ->where('usr.usr_level', 4);
                    // });
            }else if(auth()->user()->usr_level === 1){
                $query->where('usr.usr_level', '>', 1);
            }
            
            // if(auth()->user()->usr_level === 1){
            //     $query->where('usr.usr_level', '>', 1);
            // }else if(auth()->user()->usr_level === 3){
            //     $query->where('usr.usr_level', '=', 4);
            // }
            // It seems we no longer delete users, this condition checks what are actives accounts
            $query->where('usr.usr_active', 1);
            // Apply ordering
            $query->orderBy($orderByColumn, $orderDirection);
            $query->distinct();
    
            // Use paginate method for infinite scrolling or simply limiting the number of results per page
            return $query->paginate($perPage, ['*'], 'page', $page);
        }
        catch (Exception $e) {
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }

    //Get suggested names
    public function getSuggestedNames($query)
    {
        // Validate the query
        if (empty($query)) {
            return response()->json([]);
        }

        // Fetch names from the database (assuming User model)
        if(auth()->user()->usr_level === 0 || auth()->user()->usr_level === 1){
            $suggestions = AgencyProfileModel::where('agn_head_fname', 'LIKE', "%$query%")
                ->get(['agn_id AS head_id', 'agn_head_fname AS head_fname', 'agn_head_mi AS head_mi', 'agn_head_lname AS head_lname', 'agn_head_sfx AS head_sfx']);
        }else{
            $suggestions = LibraryOffices::where('ofc_head_fname', 'LIKE', "%$query%")->where('ofc_agn_id', auth()->user()->usr_agn_id)
                ->get(['ofc_id AS head_id', 'ofc_head_fname AS head_fname', 'ofc_head_mi AS head_mi', 'ofc_head_lname AS head_lname', 'ofc_head_sfx AS head_sfx']);
        }

        return response()->json($suggestions);
    }

    // //Get List of Offices per Agency
    public function getOffices($agencyID)
    {
        $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
        $office_list = LibraryOffices::where('ofc_agn_id', $agencyID)->orderBy('ofc_name', 'ASC')->get();

        return response()->json($office_list);
    }

    //Save Agency / Institution record
    public function saveUser(Request $request, UserLogsController $log) {
        try{
            $messages = [
                'required' => 'This field is required.',
                'usr_email.email' => 'Please enter a valid email address.',
                'usr_email.unique' => 'Email Address already exists.',
                'usr_mname.max' => 'Middle Initial should not exceed 5 characters.',
                'usr_sfx.max' => 'Suffix should not exceed 10 characters.',
            ];
            // Define common validation rules
            $commonRules = [
                'usr_fname' => 'required',
                'usr_lname' => 'required',
                'usr_email' => 'required|email',
                'usr_contact' => 'required',
                'usr_position' => 'required',
                'usr_agency' => 'required',
                'usr_mname' => 'max:5',
                'usr_sfx' => 'max:10',
            ];
            // Conditionally add the unique rule only if id is 0
            if ($request->usr_id == 0) {
                $commonRules['usr_email'] .= '|unique:tblusers,email';
            }else{
                $commonRules['usr_email'] .= '|unique:tblusers,email,' . $request->usr_id . ',usr_id';
            }

            // Additional rules for ict_project == 2
            $additionalRules = $request->usr_level == 4 || auth()->user()->usr_level == 3  ? [
                'usr_office' => 'required',
            ] : [];
            if (auth()->user()->usr_level != 3) {
                $additionalRules['usr_level'] = 'required';
            }
            // Merge common rules and additional rules
            $rules = array_merge($commonRules, $additionalRules);
            // Create validator instance
            $validator = Validator::make($request->all(), $rules, $messages);
    
            if ($validator->fails()) {
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }

            //Check if there's already an existing IS Planner in a particular agency
            if($request->usr_level == 2){
                $existingUser = User::where('usr_agn_id', $request->usr_agency)
                        ->where('usr_level', 2)
                        ->where('usr_id', '!=', $request->usr_id)
                        ->first();
                if($existingUser){
                    return response()->json(['status' => 'isExisting', 'errors' => "There's already an existing IS Planner under this Agency. Please try again."]);
                }
            }

            // Access request data
            $data = $request->all();
            if (auth()->user()->usr_id) {
                //Save or update agency record
                $user_level = auth()->user()->usr_level == 3 ? 4 : $data['usr_level'];
                $action = ($data['usr_id'] > 0) ? 'Updated Existing User Account: ' : 'Added New User Account: ';
                $middle_initial = empty($data['usr_mname']) ? '' : (Str::endsWith($data['usr_mname'], '.') ? $data['usr_mname'] : $data['usr_mname'].'.');
                //Save or update agency record
                $user = User::updateOrCreate(
                    ['usr_id' => $data['usr_id']],
                    [
                        'usr_fname' => $data['usr_fname'],
                        'usr_mname' => $middle_initial,
                        'usr_lname' =>  $data['usr_lname'],
                        'usr_sfx' => $data['usr_sfx'],
                        'usr_level' => $user_level,
                        'usr_agn_id' => $data['usr_agency'],
                        'usr_ofc_id' => $data['usr_office'],
                        'usr_position' => $data['usr_position'],
                        'usr_contact' => $data['usr_contact'],
                        'email' => $data['usr_email'],
                        //'password' => '',
                        'usr_active' => 1,
                    ]
                );
                $check_previous_account = AgencyProfileModel::where('agn_id',$data['usr_agency']);
                // Conditionally set the password only if usr_id is 0
                if ($data['usr_id'] == 0) {
                    $systemGeneratedPassword = "Dost@" . rand(1000, 9999);
                    Session::put('systemGeneratedPassword', $systemGeneratedPassword);
                    $user->password = bcrypt($systemGeneratedPassword);
                    $user->save();

                    //Set User is first Login to true
                    $user->usr_firstLogin = 0;
                    $user->save();
                }
                //Update Agency Profile for ISP Planner
                $agency = new AgencyProfileModel;
                if($data['usr_level'] == 2){
                    AgencyProfileModel::where('agn_id', $data['usr_agency'])
                    ->update(
                        [
                            'agn_isp_fname' => $data['usr_fname'],
                            'agn_isp_mi' => $middle_initial,
                            'agn_isp_lname' =>  $data['usr_lname'],
                            'agn_isp_sfx' => $data['usr_sfx'],
                            'agn_isp_office' => $data['usr_office'] ?? '',
                            'agn_isp_position' => $data['usr_position'],
                            'agn_isp_contact' => $data['usr_contact'],
                            'agn_isp_email' => $data['usr_email'],
                        ]
                    );
                    //Update details if user was previously assigned as Agency Focal person
                    AgencyProfileModel::where('agn_id', $data['usr_agency'])
                    ->where('agn_cntct_email', $data['usr_email'])
                    ->update(
                        [
                            'agn_cntct_fname' => "",
                            'agn_cntct_mi' => "",
                            'agn_cntct_lname' =>  "",
                            'agn_cntct_sfx' => "",
                            'agn_cntct_num' => "",
                            'agn_cntct_email' => "",
                        ]
                    );
                //Update Agency Profile for Agency Focal person
                }else if($data['usr_level'] == 3){
                    AgencyProfileModel::where('agn_id', $data['usr_agency'])
                    ->update(
                        [
                            'agn_cntct_fname' => $data['usr_fname'],
                            'agn_cntct_mi' => $middle_initial,
                            'agn_cntct_lname' =>  $data['usr_lname'],
                            'agn_cntct_sfx' => $data['usr_sfx'],
                            'agn_cntct_num' => $data['usr_contact'],
                            'agn_cntct_email' => $data['usr_email'],
                        ]
                    );

                    //Update details if user was previously assigned as IS Planner
                    AgencyProfileModel::where('agn_id', $data['usr_agency'])
                    ->where('agn_isp_email', $data['usr_email'])
                    ->update(
                        [
                            'agn_isp_fname' => "",
                            'agn_isp_mi' => "",
                            'agn_isp_lname' =>  "",
                            'agn_isp_sfx' => "",
                            'agn_isp_office' => "",
                            'agn_isp_position' => "",
                            'agn_isp_contact' => "",
                            'agn_isp_email' => "",
                        ]
                    );
                //Update Agency Profile for Agency Focal person
                }else if($data['usr_level'] == 4){
                    //Update details if user was previously assigned as Agency Focal person
                    AgencyProfileModel::where('agn_id', $data['usr_agency'])
                    ->where('agn_cntct_email', $data['usr_email'])
                    ->update(
                        [
                            'agn_cntct_fname' => "",
                            'agn_cntct_mi' => "",
                            'agn_cntct_lname' =>  "",
                            'agn_cntct_sfx' => "",
                            'agn_cntct_num' => "",
                            'agn_cntct_email' => "",
                        ]
                    );
                    //Update details if user was previously assigned as IS Planner
                    AgencyProfileModel::where('agn_id', $data['usr_agency'])
                    ->where('agn_isp_email', $data['usr_email'])
                    ->update(
                        [
                            'agn_isp_fname' => "",
                            'agn_isp_mi' => "",
                            'agn_isp_lname' =>  "",
                            'agn_isp_sfx' => "",
                            'agn_isp_office' => "",
                            'agn_isp_position' => "",
                            'agn_isp_contact' => "",
                            'agn_isp_email' => "",
                        ]
                    );
                }

                //Save Logs
                $log->save_logs($action . $data['usr_fname']. ' '. $data['usr_mname']. ' '.$data['usr_lname'].' '.$data['usr_sfx']);

                return response()->json(['status' => 'success', 'data' => null]);
            }
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }      
    }

    //Delete user account record
    public function deleteUser($id){
        try{
            // Retrieve usr_office, usr_agency, and usr_level columns for the user
            $user = User::where('usr_id', $id)->first(['usr_agn_id', 'usr_level']);

            $usrAgnId = $user->usr_agn_id; 
            $usrLevel = $user->usr_level; 

            if($usrLevel == 2){
                //IS Planner
                AgencyProfileModel::where('agn_id', $usrAgnId)
                ->update(
                    [
                        'agn_isp_fname' => "",
                        'agn_isp_mi' => "",
                        'agn_isp_lname' =>  "",
                        'agn_isp_sfx' => "",
                        'agn_isp_office' => "",
                        'agn_isp_position' => "",
                        'agn_isp_contact' => "",
                        'agn_isp_email' => "",
                    ]
                );
            }else if($usrLevel == 3){
                //Agency Focal Person
                AgencyProfileModel::where('agn_id', $usrAgnId)
                ->update(
                    [
                        'agn_cntct_fname' => "",
                        'agn_cntct_mi' => "",
                        'agn_cntct_lname' =>  "",
                        'agn_cntct_sfx' => "",
                        'agn_cntct_num' => "",
                        'agn_cntct_email' => "",
                    ]
                );
            }

            User::where('usr_id', $id)->delete();
    
            return response()->json(['status' => 'success', 'data' => null]);
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }

    //Send invite notification to the created user
    public function sendInviteConfirmation(Request $request) {
        $email = $request->input('email');
        $form = $request->input('form');
        $url = $request->input('url');
        $password = Session::get('systemGeneratedPassword') ?? '';
        
        try {
            Mail::to($email)->send(new InviteConfirmation($form, $password, $url));
            Session::forget('systemGeneratedPassword');

            return response()->json(['message' => 'Invite confirmation sent successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to send invite confirmation: ' . $e->getMessage()], 500);
        }
    } 
}