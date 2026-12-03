<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\agcEventStatus;
use backend\models\Events;
use backend\models\Event_Att;
use backend\models\Officers;

/**
 * ParamsSearch represents the model behind the search form about `backend\models\Events`.
 */
class EventsSearch extends Events {

    public function rules() {
        return [
			[['event_date', 'event_name',], 'safe'],
            [['club_id','event_status_id'], 'integer'],
        ];
    }

    public function scenarios() {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function search($params) {
        $query = Events::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
		$hasSearchFilters = !empty($this->event_date)
			|| !empty($this->club_id)
			|| !empty($this->event_status_id)
			|| !empty($this->event_name);
		$query->limit($hasSearchFilters ? 5000 : 1000);
		if (!$hasSearchFilters) {
			$today = date('Y-m-d', strtotime(Yii::$app->controller->getNowTime()));
			$this->event_date = $today . ' - ' . $today;
		}

		if(!isset($params['sort'])) { $query->orderBy( [ 'event_date' => SORT_DESC, 'cal_start_time' => SORT_ASC ] ); }
		
		$CanSignup = agcEventStatus::getCanSignup();
		$query->andFilterWhere(['in','event_status_id',$CanSignup]);
		
        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
		if ( (yii::$app->controller->hasPermission('calendar/all')) || (yii::$app->controller->hasPermission('events/all')) ) { }	// Sees All Events
		elseif ( (array_intersect([8,9],$_SESSION['privilege']))  && isset(Yii::$app->user->identity->clubs)) {	// Have CIO or Calendar Cord and Clubs set
			$query->andFilterWhere(['in','club_id',json_decode(Yii::$app->user->identity->clubs)]); }
		else {																							// Is Officer or Is Range POC
			$o_clubs = Officers::getOfficerClubs();
			$badgeAccess = ['or'];
			if ($o_clubs) {
				$badgeAccess[] = ['in', 'club_id', $o_clubs];
			}
			if (isset($_SESSION['badge_number'])) {
				$badgeAccess[] = ['cal_inst' => $_SESSION['badge_number']];
			}
			$query->andWhere($badgeAccess);
		}
		
        if (!empty($this->event_date)) {
			$dateRange = explode(' - ', trim($this->event_date), 2);
			if (count($dateRange) === 2) {
				$startDate = \DateTimeImmutable::createFromFormat('!Y-m-d', trim($dateRange[0]));
				$startErrors = \DateTimeImmutable::getLastErrors();
				$endDate = \DateTimeImmutable::createFromFormat('!Y-m-d', trim($dateRange[1]));
				$endErrors = \DateTimeImmutable::getLastErrors();
				if (
					!$startDate
					|| !$endDate
					|| ($startErrors !== false && ($startErrors['warning_count'] || $startErrors['error_count']))
					|| ($endErrors !== false && ($endErrors['warning_count'] || $endErrors['error_count']))
					|| $endDate < $startDate
					|| $startDate->format('Y-m-d') !== trim($dateRange[0])
					|| $endDate->format('Y-m-d') !== trim($dateRange[1])
				) {
					$this->addError('event_date', 'Select a valid event date range.');
					$query->andWhere('0=1');
				} else {
					$query->andWhere(['>=', 'event_date', $startDate->format('Y-m-d')]);
					$query->andWhere(['<', 'event_date', $endDate->modify('+1 day')->format('Y-m-d')]);
				}
			} else {
				$query->andFilterWhere(['like', 'event_date', $this->event_date]);
			}
		}
		if(!empty($this->club_id)) {  			$query->andFilterWhere(['club_id' => $this->club_id]); }
		if(!empty($this->event_status_id)) {	$query->andFilterWhere(['event_status_id' => $this->event_status_id]); }
		if(!empty($this->event_name)) {			$query->andFilterWhere(['like', 'event_name', $this->event_name]); }
		
//yii::$app->controller->createLog(true, 'trex-b-m-s-es', 'Raw Sql: '.var_export($query->createCommand()->getRawSql(),true));
        return $dataProvider;
    }
}
