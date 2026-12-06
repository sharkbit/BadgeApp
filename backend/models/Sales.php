<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "privilege".
 *
 * @property integer $id
 */
class Sales extends \yii\db\ActiveRecord {
    /**
     * @inheritdoc
     */
	public $badge_number;
	public $first_name;
	public $last_name;
	public $address;
	public $zip;
	public $city;
	public $state;
	public $email;
	public $cart;
	public $tax;
	public $total;
	public $payment_method;
    public static function tableName() {
        return ;//'null';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['badge_number', 'total','payment_method','first_name','last_name','address','city','state','zip'], 'required'],
            [['first_name','last_name','address','city','state','email','cart','payment_method'], 'string'],
			[['badge_number','zip'], 'integer'],
            [['total','tax'], 'number'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'address' => 'Address',
			'badge_number'=>'Badge Number',
			'cart' => 'cart',
			'city' => 'City',
			'email' => 'Email',
			'first_name' => 'First Name',
			'last_name' => 'Last Name',
            'payment_method' => 'Payment Method',
			'state' => 'State',
			'total' => 'Total',
        ];
    }
}
