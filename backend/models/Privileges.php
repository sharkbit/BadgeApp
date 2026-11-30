<?php

namespace backend\models;

use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "privilege".
 *
 * @property integer $id
 */
class Privileges extends \yii\db\ActiveRecord {
    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'user_privileges';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['privilege', 'priv_sort','timeout'], 'required'],
            [['privilege'], 'string'],
			[['priv_sort','restricted','up_is_active','up_is_default'], 'integer'],
            [['timeout'], 'integer', 'min'=>2, 'max' => 60],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
			'privilege' => 'Privilege Title',
            'priv_sort' => 'Sort Order',
            'timeout' => 'Time-out',
            'privilege' => 'User Privilege',
			'up_is_active' => 'Is Active',
			'up_is_default' => 'Is Default',
        ];
    }

	public static function getDefaultId() {
		return (int) self::find()
			->select(['id'])
			->where(['up_is_default' => 1])
			->scalar();
	}

    public static function getPrivList($restrict=false,$only_active=true) {
		$query = self::find()
			->select(['id', 'privilege'])
			->orderBy(['priv_sort' => SORT_ASC]);
			
		if ($restrict) {
			$query->andWhere(['restricted' => 0]);
		}
		if ($only_active) {
			$query->andWhere(['up_is_active' => 1]);
		}

		//yii::$app->controller->createLog(true, 'trex_sssqll', var_export($query->createCommand()->getRawSql(),true));
		$privArray = $query->all();
        return ArrayHelper::map($privArray,'id','privilege');
    }
}
