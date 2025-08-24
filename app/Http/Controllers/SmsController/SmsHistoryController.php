<?php

namespace App\Http\Controllers\SmsController;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\SmsModel\SmsHistory;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Throwable;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Str;


class SmsHistoryController extends Controller
{
    function sendDEMO_CISS_SMS(Request $request){
		
        return 'ok';
        if(isset($_POST['phone'])  && isset($_POST['msgBody'])  && isset($_POST['smsType']) && isset($_POST['companyId']) )
        {    
                 // && isset($_POST['companyId'])
                $companyId = $_POST['companyId'];
                $phone = $_POST['phone'];
                $msgbody = $_POST['msgBody'];
                $smsType = $_POST['smsType'];
       
                $aSmsDetails = new SmsHistory;
                $aSmsDetails->companyNameId = $companyId;
                $aSmsDetails->phone = $phone;
                $aSmsDetails->smsType = $smsType;
                $aSmsDetails->msgBody = $msgbody;
                 
                $count = $length = Str::length($msgbody);
                if($smsType == 'text' || $smsType == 'Text'){
                     $count =  (int) (($count/121) + 1);
                }else {
                    $count =  (int) (($count/61) + 1);
                }
                $aSmsDetails->smsCount = $count;
                $aSmsDetails->smsDate = Carbon::now()->toDateString(); 
        
                $res = $aSmsDetails->save();

                $apikey = 'starhair607fe476853fa7.85800013';
                $senderId = '8809612446121';
 
          
              $url = "http://bulksms.smsbuzzbd.com/smsapi";
              $data = [
                    "api_key" => $apikey,
                    "type" => $smsType,
                    "contacts" => $phone,
                    "senderid" => $senderId,
                    "msg" => $msgbody,
                  ];
              $ch = curl_init();
              curl_setopt($ch, CURLOPT_URL, $url);
              curl_setopt($ch, CURLOPT_POST, 1);
              curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
              curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
              curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
              $response = curl_exec($ch);
              curl_close($ch);
              echo $response;
         
        }
        else 
            echo 'data not found';
    }
    
    public function send3IEnterpriseSMS(Request $request){
       
     if(isset($_POST['phone'])  && isset($_POST['msgBody'])  && isset($_POST['smsType']) && isset($_POST['companyId']) )
        {    
                return 'Ok';
                 // && isset($_POST['companyId'])
                $companyId = $_POST['companyId'];
                $phone = $_POST['phone'];
                $msgbody = $_POST['msgBody'];
                $smsType = $_POST['smsType'];
       
                $aSmsDetails = new SmsHistory;
                $aSmsDetails->companyNameId = $companyId;
                $aSmsDetails->phone = $phone;
                $aSmsDetails->smsType = $smsType;
                $aSmsDetails->msgBody = $msgbody;
                 
                $count = $length = Str::length($msgbody);
                if($smsType == 'text' || $smsType == 'Text'){
                     $count =  (int) (($count/121) + 1);
                }else {
                    $count =  (int) (($count/61) + 1);
                }
                $aSmsDetails->smsCount = $count;
                $aSmsDetails->smsDate = Carbon::now()->toDateString(); 
        
                $res = $aSmsDetails->save();

                $apikey = 'starhair607fe476853fa7.85800013';
                $senderId = '8809612446121';
 
          
              $url = "http://bulksms.smsbuzzbd.com/smsapi";
              $data = [
                    "api_key" => $apikey,
                    "type" => $smsType,
                    "contacts" => $phone,
                    "senderid" => $senderId,
                    "msg" => $msgbody,
                  ];
              $ch = curl_init();
              curl_setopt($ch, CURLOPT_URL, $url);
              curl_setopt($ch, CURLOPT_POST, 1);
              curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
              curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
              curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
              $response = curl_exec($ch);
              curl_close($ch);
              echo $response;
         
        }
        else 
            echo 'data not found';
    }
    
    // https://bulksmsbd.net/ balance available 17 tk per sms 0.35
    public function sendGNEnterpriseSMS22(Request $request){
         
        
        if(isset($_POST['phone'])  && isset($_POST['msgBody'])  && isset($_POST['smsType']) && isset($_POST['companyId']) )
        {    
            try {    
                
                $companyId = $_POST['companyId'];
                $phone = $_POST['phone'];
                $msgbody = $_POST['msgBody'];
                $smsType = $_POST['smsType'];
                
                $aSmsDetails = new SmsHistory;
                $aSmsDetails->companyNameId = $companyId;
                $aSmsDetails->phone = $phone;
                $aSmsDetails->smsType = $smsType;
                $aSmsDetails->msgBody = $msgbody;
                 
                $count = $length = Str::length($msgbody);
                if($smsType == 'text' || $smsType == 'Text'){
                     $count =  (int) (($count/121) + 1);
                }else {
                    $count =  (int) (($count/61) + 1);
                }
                $aSmsDetails->smsCount = $count;
                $aSmsDetails->smsDate = Carbon::now()->toDateString(); 
        
                $res = $aSmsDetails->save();

                // $apikey = 'starhair607fe476853fa7.85800013';
                // $senderId = '8809612446121';
                
                $apikey = 'gYJDlxJt4NIpbGJyhCXr';
                $senderId = '8809617620270';
 
 
          
              $url ="https://bulksmsbd.net/api/smsapi";// "http://bulksms.smsbuzzbd.com/smsapi";
              // http://bulksmsbd.net/api/smsapi?api_key=gYJDlxJt4NIpbGJyhCXr&type=text&number=Receiver&senderid=8809617620270&message=TestSMS
              $data = [
                    "api_key" => $apikey,
                    "type" => $smsType,
                    "number" => $phone,
                    "senderid" => $senderId,
                    "message" => $msgbody,
                  ];
              $ch = curl_init();
              curl_setopt($ch, CURLOPT_URL, $url);
              curl_setopt($ch, CURLOPT_POST, 1);
              curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
              curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
              curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
              $response = curl_exec($ch);
              curl_close($ch);
              echo $response;
            }catch(Exception $ex){
                echo $ex;
            }
         
        }
        else 
           echo 'data not found';
    }
    
    
    
    
      // alamin vai new api
     public function sendGNEnterpriseSMS(Request $request){
       
        if(isset($_POST['phone'])  && isset($_POST['msgBody'])  && isset($_POST['smsType']) && isset($_POST['companyId']) )
        {    
            try {    
                
                $companyId = 1;//  $_POST['companyId'];
                $phone =  $_POST['phone'];
                $msgbody =  $_POST['msgBody'];
                $smsType = $_POST['smsType'];
                
                $aSmsDetails = new SmsHistory;
                $aSmsDetails->companyNameId = $companyId;
                $aSmsDetails->phone = $phone;
                $aSmsDetails->smsType = $smsType;
                $aSmsDetails->msgBody = $msgbody;
                 
                $count = $length = Str::length($msgbody);
                if($smsType == 'text' || $smsType == 'Text'){
                     $count =  (int) (($count/121) + 1);
                }else {
                    $count =  (int) (($count/61) + 1);
                }
                $aSmsDetails->smsCount = $count;
                $aSmsDetails->smsDate = Carbon::now()->toDateString(); 
                $res = $aSmsDetails->save();

                $apikey = "45c937f8c427a9a9";
                $senderId = "GN ENTPRISE";
                $secretkey = "fa707edf";
 
                $data = [
                   
                    "apikey" => $apikey,
                    "secretkey"=>  $secretkey,
                    "callerID" => $senderId,
                    "toUser" => $phone,
                    "messageContent" => $msgbody
                  ];
                  
               $post_data = json_encode($data);
 
 
               $curl = curl_init();
                curl_setopt_array($curl, array(
                  CURLOPT_URL => 'http://apismpp.revesms.com/sendtext',
                  CURLOPT_RETURNTRANSFER => true,
                  CURLOPT_ENCODING => '',
                  CURLOPT_MAXREDIRS => 10,
                  CURLOPT_TIMEOUT => 0,
                  CURLOPT_FOLLOWLOCATION => true,
                  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                  CURLOPT_CUSTOMREQUEST => 'POST',
                  CURLOPT_POSTFIELDS =>$post_data,
                  CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json'
                  ),
                ));
                
                $response = curl_exec($curl);
                curl_close($curl);
              
              echo $response;
            }catch(Exception $ex){
                echo $ex;
            }
         
        }
         else 
           echo 'data not found';
    }
    
    
    public function testSMSAPI(Request $request){
         
       // return $request->all();  
        
       // if(isset($_POST['phone'])  && isset($_POST['msgBody'])  && isset($_POST['smsType']) && isset($_POST['companyId']) )
        {    
            try {    
                
               // $companyId = $_POST['companyId'];
                // $phone = $_POST['phone'];
                // $msgbody = $_POST['msgBody'];
                // $smsType = $_POST['smsType'];
                
                // $aSmsDetails = new SmsHistory;
                // $aSmsDetails->companyNameId = 1;// $companyId;
                // $aSmsDetails->phone = $phone;
                // $aSmsDetails->smsType = $smsType;
                // $aSmsDetails->msgBody = $msgbody;
                 
                // $count = $length = Str::length($msgbody);
                // if($smsType == 'text' || $smsType == 'Text'){
                //      $count =  (int) (($count/121) + 1);
                // }else {
                //     $count =  (int) (($count/61) + 1);
                // }
                // $aSmsDetails->smsCount = $count;
                // $aSmsDetails->smsDate = Carbon::now()->toDateString(); 
        
              //  $res = $aSmsDetails->save();

                $apikey = '45c937f8c427a9a9';
                $senderId = 'GN ENTPRISE';
                $secretkey = "fa707edf";
 
 
          
            //  $url = "http://apismpp.revesms.com/sendtext?apikey=". $apikey. "&secretkey=".$secretkey."&callerID=".$senderId."&toUser=".$phone."&messageContent=".$msgbody;
              $url = "http://apismpp.revesms.com/sendtext?apikey=45c937f8c427a9a9&secretkey=fa707edf&callerID=GN%20ENTPRISE&toUser=01731540704&messageContent=iamstudentneee";

              $data = [
                   
                    "apikey" => $apikey,
                    "secretkey"=>  $secretkey,
                    "callerID" => $senderId,
                    "toUser" => "8801811456084",// $phone,
                    "messageContent" => "iamstudent new1",
                  ];
                  
             
                  
                  
              $ch = curl_init();
              curl_setopt($ch, CURLOPT_URL, $url);
            //  curl_setopt($ch, CURLOPT_POST, 1);
            //  curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
           //   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
              curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
              $response = curl_exec($ch);
              curl_close($ch);
              return $response;
            }catch(Exception $ex){
                return $ex;
            }
         
        }
       // else 
        //   echo 'data not found';
    }
    
     public function testSMSAPI33(Request $request){
         
      //  return $request->all();  
        
       // if(isset($_POST['phone'])  && isset($_POST['msgBody'])  && isset($_POST['smsType']) && isset($_POST['companyId']) )
        {    
            try {    
                
               // $companyId = $_POST['companyId'];
                // $phone = $_POST['phone'];
                // $msgbody = $_POST['msgBody'];
                // $smsType = $_POST['smsType'];
                
                // $aSmsDetails = new SmsHistory;
                // $aSmsDetails->companyNameId = 1;// $companyId;
                // $aSmsDetails->phone = $phone;
                // $aSmsDetails->smsType = $smsType;
                // $aSmsDetails->msgBody = $msgbody;
                 
                // $count = $length = Str::length($msgbody);
                // if($smsType == 'text' || $smsType == 'Text'){
                //      $count =  (int) (($count/121) + 1);
                // }else {
                //     $count =  (int) (($count/61) + 1);
                // }
                // $aSmsDetails->smsCount = $count;
                // $aSmsDetails->smsDate = Carbon::now()->toDateString(); 
        
              //  $res = $aSmsDetails->save();

                $apikey = '45c937f8c427a9a9';
                $senderId = 'GN ENTPRISE';
                $secretkey = "fa707edf";
                
                $data = [
                   
                    "apikey" => $apikey,
                    "secretkey"=>  $secretkey,
                    "callerID" => $senderId,
                    "toUser" => "8801811456084",// $phone,
                    "messageContent" => "iamstudent new1",
                  ];
                  
               $post_data = json_encode($data);
 
 
               $curl = curl_init();

                curl_setopt_array($curl, array(
                  CURLOPT_URL => 'http://apismpp.revesms.com/sendtext',
                  CURLOPT_RETURNTRANSFER => true,
                  CURLOPT_ENCODING => '',
                  CURLOPT_MAXREDIRS => 10,
                  CURLOPT_TIMEOUT => 0,
                  CURLOPT_FOLLOWLOCATION => true,
                  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                  CURLOPT_CUSTOMREQUEST => 'POST',
                  CURLOPT_POSTFIELDS =>$post_data,
                  CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json'
                  ),
                ));
                
                $response = curl_exec($curl);
                
                curl_close($curl);
                echo $response;
              
              
              
            }catch(Exception $ex){
                return $ex;
            }
         
        }
       // else 
        //   echo 'data not found';
    }
    
    
    
}
