<?php
include_once("config.php");
require_once __DIR__ . '/vendor/autoload.php';

use infobip\api\client\SendSingleTextualSms;
use infobip\api\configuration\BasicAuthConfiguration;
use infobip\api\model\sms\mt\send\textual\SMSTextualRequest;



class Sms{

        private $table_name = SMS_PACKAGE;
        public function __construct() {
		$this -> connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this -> connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}
        
	public function send_sms($from ,$to , $msg) {
	// Initializing SendSingleTextualSms client with appropriate configuration
	$client = new SendSingleTextualSms(new BasicAuthConfiguration(USERNAME, PASSWORD));
	// Creating request body
	$requestBody = new SMSTextualRequest();
	$requestBody->setFrom('Insights');
	//number where we send the msg
	$requestBody->setTo([$to]);
	//massages send by user
	$requestBody->setText($msg);

	// Executing request
            try {
                    $response = $client->execute($requestBody);
                    $sentMessageInfo = $response->getMessages()[0];
                    //echo "Message ID: " . $sentMessageInfo->getMessageId() . "\n";
                    //echo "Receiver: " . $sentMessageInfo->getTo() . "\n";
                    //echo "Message status: " . $sentMessageInfo->getStatus()->getName();
            } catch (Exception $exception) {
                    //echo "HTTP status code: " . $exception->getCode() . "\n";
                    //echo "Error message: " . $exception->getMessage();
            }
	}
        public function sms_limit_check()
        {
            $sql = sprintf("SELECT * FROM %s where sms_limit > 1 ", $this->table_name);
            $ins_res = mysqli_query($this->connection, $sql);
		
            if(mysqli_num_rows($ins_res) > 0) {
                            return true;
                    }
                    else {
                            return false;
                    }
	
        }
        public function deduct_sms_limit()
        {
            $sql = sprintf("update %s SET sms_limit = sms_limit-1 where id = 1 ", $this->table_name);
            $query = mysqli_query($this->connection, $sql);
			
                if ($query) {
                        return true;
                }
                else {
                        return false;
                }
        }
}
?>