<?php
namespace backend\controllers;

class PaymentController extends AdminController {

	public static function GetPaymentTypes($confParams=false,$store=false,$all=false) {
		if (!empty($all)) {
			$myPaymentTypes=[
				'cas'=>'Cash',
				'chk'=>'Check',
				'cre'=>'Credit',
				'pos'=>'POS',
				'onl'=>'Online',
				'oth'=>'Other'
			];
		} else {
			//Active Payment Types
			$myPaymentTypes=['pos'=>'POS'];
		}
		return $myPaymentTypes;
	}
}
