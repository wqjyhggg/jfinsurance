<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Box\Spout\Common\Type;
use Box\Spout\Writer\WriterFactory;

class Plan extends MY_Controller {
  private $merchentID = "300203256";
  private $apikey = "634E4AFd7Eda4dcEaA2976207A7C92bb";
  public $error;
  public $page_limit = 20;
  public $topnpackagename = array(
    'single_medical_plan' => "Single medical plan",
    'optional_plan' => "Optional plan",
  );
  public $toppackagename = array(
    'all_inclusive' => "All Inclusive plan",
    'single_medical_plan' => "Single medical plan",
    'annual_plan' => "Annual plan",
    'optional_plan' => "Optional plan",
  );
  public $french_plan = array("JES", "JESP", "JFS", "TOP", "JFPL", "JFGD", "JFOS", "JFVTC", "JFR");
  
  public $with_price_plan = array("JFR", "JFVTC", "TOP", "TOPN");
  public $without_price_plan = array("JES", "JFE", "JFGD", "JFOS", "JFP", "JFPL", "JFS", "JFSL", "JUS", "NUS", "TCS");

  /**
   * Index Page for this controller.
   */
  public function index()
  {
    $beuser = $this->func_model->verify_login();
    $this->load->model('status_model');
    $this->load->model('product_model');
    $this->load->model('plan_model');

    if ($this->session->userdata('fromsekey')) {
      redirect('user/login');
    }

    $data = array();

    $data['beuser'] = $beuser;
    $data['firstname'] = $this->input->get_post('firstname');
    $data['lastname'] = $this->input->get_post('lastname');
    $data['birthday'] = $this->input->get_post('birthday');
    $data['birthday2'] = $this->input->get_post('birthday2');
    $data['policy'] = $this->input->get_post('policy');
    $data['apply_date'] = $this->input->get_post('apply_date');
    $data['apply_date2'] = $this->input->get_post('apply_date2');
    $data['arrival_date'] = $this->input->get_post('arrival_date');
    $data['arrival_date2'] = $this->input->get_post('arrival_date2');
    $data['effective_date'] = $this->input->get_post('effective_date');
    $data['effective_date2'] = $this->input->get_post('effective_date2');
    $data['expiry_date'] = $this->input->get_post('expiry_date');
    $data['expiry_date2'] = $this->input->get_post('expiry_date2');
    $data['uname'] = $this->input->get_post('uname');
    $data['student_id'] = $this->input->get_post('student_id');
    $data['batch_number'] = $this->input->get_post('batch_number');
    $data['status_id'] = $this->input->get_post('status_id');
    $data['product_short'] = $this->input->get_post('product_short');
    $data['province2'] = $this->input->get_post('province2');
    $data['country2'] = $this->input->get_post('country2');
    $data['monthlypay'] = $this->input->get_post('monthlypay');
    $data['morefilter'] = (empty($data['firstname'])
      && empty($data['lastname'])
      && empty($data['birthday'])
      && empty($data['birthday2'])
      && empty($data['apply_date'])
      && empty($data['apply_date2'])
      && empty($data['arrival_date'])
      && empty($data['arrival_date2'])
      && empty($data['effective_date'])
      && empty($data['effective_date2'])
      && empty($data['expiry_date'])
      && empty($data['expiry_date2'])
      && empty($data['uname'])
      && empty($data['student_id'])
      && empty($data['status_id'])
      && empty($data['product_short'])
      && empty($data['country2'])
      && empty($data['monthlypay'])
      && empty($data['batch_number'])) ? 1 : 0;

    $data['product_list'] = $this->product_model->product_list();
    $prod2 = array();
    foreach ($data['product_list'] as $key => $value) {
      if ($value['calculate']) {
        $prod2[$key] = $value;
      }
    }
    $data['product_list_a'] = $prod2;
    $data['status_list'] = $this->status_model->status_list();

    if ($this->input->get_post('search')) {
      /* plan_id, policy, batch_number, full_name, status_id, effective_date, firstname(customer), lastname(customer), agent_firstname, agent_lastname */
      $sArr = $this->input->post();
      if (empty($sArr)) {
        $sArr = $this->input->get();
      }
      if (isset($sArr["monthlypay"])) {
        if ($sArr["monthlypay"] != 1) {
          unset($sArr["monthlypay"]);
        }
      }
      $data['plan_list'] = $this->plan_model->plan_search($sArr, $this->page_limit, $this->input->get('per_page'));
      $data['plan_total'] = $this->plan_model->plan_search_count($sArr);
      $this->session->set_userdata('policy_search', json_encode($sArr));
    } else if ($this->input->get('q')) {
      $para = array('policy_match' => $this->input->get('q'));
      $data['plan_list'] = $this->plan_model->plan_search($para, $this->page_limit, $this->input->get('per_page'));
      $data['plan_total'] = $this->plan_model->plan_search_count($para);
      $this->session->set_userdata('policy_search', json_encode($para));
    } else {
      $data['plan_list'] = array();
      $data['plan_total'] = 0;
      $this->session->unset_userdata('policy_search');
    }
    $data['search_url'] = current_url();
    $data['add_url'] = base_url("plan/add");
    $data['export_list'] = base_url("plan/export_list");
    $data['edit_url'] = base_url("plan/edit") . "/";
    $data['copy_url'] = base_url("plan/copy") . "/";
    $data['renewal_url'] = base_url("plan/renewal") . "/";
    $data['pdf_url'] = base_url("plan/pdf") . "/";
    $data['province_url'] = base_url("geo/province/");
    $data['country_url'] = base_url("geo/country/");
    $data['sendpackage_url'] = base_url("plan/sendpackage") . "/";
    if (!empty($data['country2'])) {
      $data['province_url'] .= "/" . $data['country2'];
      $data['country_url'] .= "/" . $data['country2'];
      if (!empty($data['province2'])) {
        $data['province_url'] .= "/" . $data['province2'];
      }
    }


    $data['export_logo_url'] = base_url('plan/exportlogo') . "/";
    $data['export_price_url'] = base_url('plan/exportprice') . "/";
    $data['export_logo_price_option'] = FALSE;
    if (($beuser['user_group_id'] < 100) || ($beuser['user_id'] == 3744)) $data['export_logo_price_option'] = TRUE;

    $this->session->set_userdata('withlogo', 1);
    if (($beuser['user_group_id'] != 103) && ($beuser['user_group_id'] != 106)) {
      $this->session->set_userdata('withprice', 1);
    } else {
      $this->session->set_userdata('withprice', 0);
    }

    $this->load->library('pagination');
    $config['base_url'] = site_url('plan');
    $config['enable_query_strings'] = TRUE;
    $config['page_query_string'] = TRUE;
    $config['per_page'] = $this->page_limit;
    $config['total_rows'] = $data['plan_total'];
    $config['first_tag_open'] = "<li class='cpagination'>";
    $config['first_tag_close'] = "</li>";
    $config['last_tag_open'] = "<li class='cpagination'>";
    $config['last_tag_close'] = "</li>";
    $config['next_tag_open'] = "<li class='cpagination'>";
    $config['next_tag_close'] = "</li>";
    $config['prev_tag_open'] = "<li class='cpagination'>";
    $config['prev_tag_close'] = "</li>";
    $config['cur_tag_open'] = "<li class='cpagination' style='background-color:#ddd'>";
    $config['cur_tag_close'] = "</li>";
    $config['num_tag_open'] = "<li class='cpagination'>";
    $config['num_tag_close'] = "</li>";
    if (count($this->input->get()) > 0) {
      $getArr = $this->input->get();
      if (isset($getArr['per_page'])) {
        unset($getArr['per_page']);
      }
      $config['suffix'] = '&' . http_build_query($getArr, '', "&");
    }

    $this->pagination->initialize($config); // initiaze pagination config

    $data['pagination'] = $this->pagination->create_links(); // create pagination links


    $data['title_txt'] = 'Policy';
    $data['top_menu'] = $this->menu_model->load_top_menu();
    $data['menu'] = $this->menu_model->load_meun();
    $this->load->model('html_model');
    $data['html_model'] = $this->html_model;

    $data['csrf'] = array(
      'name' => $this->security->get_csrf_token_name(),
      'value' => $this->security->get_csrf_hash()
    );

    $this->load->common('plan/list', $data);
  }

	function monthlystatus() {
    $beuser = $this->func_model->verify_login();
    $this->load->model('status_model');
    $this->load->model('monthly_payment_model');
    $this->load->model('plan_model');

    $data = array();

    $data['beuser'] = $beuser;
    $data['status_list'] = $this->status_model->status_list();
    $data['policy'] = $this->input->get_post('policy');
    $data['date_start'] = $this->input->get_post('date_start');
    $data['date_end'] = $this->input->get_post('date_end');
    $data['firstname'] = $this->input->get_post('firstname');
    $data['lastname'] = $this->input->get_post('lastname');
    $data['paid'] = $this->input->get_post('paid');
    $data['only_last_per_policy'] = $this->input->get_post('only_last_per_policy');

    if ($this->input->get_post('search')) {
      $sArr = $this->input->post();
      if (empty($sArr)) {
        $sArr = $this->input->get();
      }
    }
    if (empty($sArr)) {
      $sArr = ["paid" => -2];
    }
    $plan = false;
    if (isset($sArr["policy"])) {
      $plan = $this->plan_model->get_plan_by_policy($sArr["policy"]);
    }
    $plan_list = $this->monthly_payment_model->plan_search($sArr, $plan);
    if (!empty($data['only_last_per_policy'])) {
      $plan_list = $this->monthly_payment_model->build_new_plan_list_onepass($plan_list);
    }
    $data['plan_list'] = $plan_list;
    $data['plan_total'] = sizeof($plan_list);

    $data['base_url'] = site_url('plan/monthlystatus');
    $data['edit_url'] = base_url("plan/edit") . "/";
    $data['pay_url'] = base_url("plan/monthlypay") . "/";
    $data['pay_status_url'] = base_url("plan/monthlypaystatus") . "/";

    $data['title_txt'] = 'Policy';
    $data['top_menu'] = $this->menu_model->load_top_menu();
    $data['menu'] = $this->menu_model->load_meun();
    $this->load->model('html_model');
    $data['html_model'] = $this->html_model;

    $data['csrf'] = array(
      'name' => $this->security->get_csrf_token_name(),
      'value' => $this->security->get_csrf_hash()
    );

    $this->load->common('plan/monthlystatus', $data);
  }

	function monthlypay($monthly_payment_id) {
    $beuser = $this->func_model->verify_login();

    $this->load->model('bambora_model');
    $rt = $this->bambora_model->do_payment($monthly_payment_id);
    die($rt);
  }

	function monthlypaystatus($monthly_payment_id) {
    $beuser = $this->func_model->verify_login();
    $this->load->model('monthly_payment_model');
    if ($mp = $this->monthly_payment_model->get_by_id($monthly_payment_id)) {
      die($mp["paid"]);
    }
    die("-2");
  }

  function export_list()
  {
    $beuser = $this->func_model->verify_login();
    $this->load->model('status_model');
    $this->load->model('product_model');
    $this->load->model('plan_model');


    $data['product_list'] = $this->product_model->product_list();
    $prod2 = array();
    foreach ($data['product_list'] as $key => $value) {
      if ($value['calculate']) {
        $prod2[$key] = $value;
      }
    }
    $data['product_list_a'] = $prod2;
    $data['status_list'] = $this->status_model->status_list();

    $policy_search = $this->session->userdata('policy_search');
    $plan_total = 0;
    if ($policy_search) {
      $sArr = json_decode($policy_search, TRUE);
      $plan_total = $this->plan_model->plan_search_count($sArr);
    }
    $w = WriterFactory::create(Type::XLSX); // for XLSX files
    $kArr = array(
      'plan_id',
      'customer_id',
      'user_id',
      'status_id',
      'policy',
      'product_short',
      'batch_number',
      'isfamilyplan',
      'apply_date',
      'arrival_date',
      'effective_date',
      'expiry_date',
      'beneficiary',
      'stable_condition',
      'rate_options',
      'holiday_rate',
      'spouse',
      'sum_insured',
      'deductible_amount',
      'dailyrate',
      'totaldays',
      'totalyears',
      'premium',
      'commission_amount',
      'street_number',
      'street_name',
      'suite_number',
      'city',
      'province2',
      'country2',
      'postcode',
      'phone1',
      'phone2',
      'institution',
      'institution_addr',
      'student_id',
      'institution_phone',
      'institution_fax',
      'contact_email',
      'contact_phone',
      'residence',
      'payinfo',
      'firstname',
      'lastname',
      'gende',
      'birthday',
      'firstname_1',
      'lastname_1',
      'gende_1',
      'birthday_1',
      'firstname_2',
      'lastname_2',
      'gende_2',
      'birthday_2',
      'firstname_3',
      'lastname_3',
      'gende_3',
      'birthday_3',
      'firstname_4',
      'lastname_4',
      'gende_4',
      'birthday_4',
      'firstname_5',
      'lastname_5',
      'gende_5',
      'birthday_5',
      'firstname_6',
      'lastname_6',
      'gende_6',
      'birthday_6',
      'firstname_7',
      'lastname_7',
      'gende_7',
      'birthday_7',
      'firstname_8',
      'lastname_8',
      'gende_8',
      'birthday_8'
    );
    $tmpfname = "/tmp/jf_policy.xlsx";
    $w->openToBrowser("Policy" . date('Ymd') . ".xlsx");
    //$w->openToFile($tmpfname);
    $w->addRow($kArr);
    for ($i = 0; $i < $plan_total; $i += $this->page_limit) {
      $policies = $this->plan_model->plan_export_search($sArr, TRUE, $this->page_limit, $i);
      foreach ($policies as $p) {
        $para = array();
        foreach ($kArr as $k) {
          $para[] = empty($p[$k]) ? '' : $p[$k];
        }
        $w->addRow($para);
      }
    }
    $w->close();
    /*
		header('Content-type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="Policy' . date('Ymd') . '.xlsx"');
		header('Content-Transfer-Encoding: binary');
		header('Expires: 0');
		header('Pragma: no-cache');
		readfile($tmpfname);
		*/
    //unlink($tmpfname);
  }

  function from_valid_family_member()
  {
    $apply_date = $this->input->post('apply_date');
    $older_than_21 = 0;
    $today = date("Y-m-d");
    for ($i = 1; $i < 9; $i++) {
      if (empty($this->input->post('gender_' . $i)) || empty($this->input->post('firstname_' . $i)) || empty($this->input->post('lastname_' . $i)) || empty($this->input->post('birthday_' . $i))) {
        continue;
      }
      $days = $this->product_model->getDays($this->input->post('birthday_' . $i), $apply_date);
      if ($days < 15) {
        $this->error['error_birthday_' . $i] = "Customer age must be old than 15 days";
      }

      $years = $this->product_model->getYears($apply_date, $this->input->post('birthday_' . $i));
      if ($years > 60) {
        $this->error['error_birthday_' . $i] = 'Member older than 61';
      }
      // As requirement change to 19
      if ($years > 19) {
        $older_than_21++;
        if ($older_than_21 >= 2) {
          $this->error['error_birthday_' . $i] = 'Multiple member older than 19';
        }
      }
    }
  }

  function top_update_valid($plan, $beuser)
  {
    if ($plan['status_id'] < 2) {
      // not available yet
      return;
    }
    $nowtm = strtotime(date('Y-m-d') . " 23:59:59");
    $effective_date = $this->input->post('effective_date');
    $effectivetm = strtotime($effective_date);
    /*
		if (($effective_date != $plan['effective_date']) && ($effective_date < $nowtm)) {
			$this->error['error_effective_date'] = "Can't back Effective Date before today";
			return ;
		}
		*/
    $nowdate = date('Y-m-d');
    if (($plan['effective_date'] <= $nowdate) && ($beuser['user_group_id'] != 1)) {
      // After effective
      $expiry_date = $this->input->post('expiry_date');
      if ($expiry_date != $plan['expiry_date']) {
        if ($plan['package'] == 'single_medical_plan') {
          if ($expiry_date < $plan['expiry_date']) {
            $this->error['error_expiry_date'] = "Expiry Date can't be back after plan effected";
          }
        } else {
          $this->error['error_expiry_date'] = "Expiry Date can't be changed";
        }
      }
      if ($this->input->post('stable_condition') != $plan['stable_condition']) {
        $this->error['error_stable_condition'] = "Stable Condition can't be changed after plan effective";
      }
      if ($this->input->post('package') != $plan['package']) {
        $this->error['error_message'] = "Package can't be changed after plan effective";
      }

      $ad_and_d_ck = $this->input->post('ad_and_d_ck');
      if ($ad_and_d_ck) $ad_and_d_ck = 1;
      $flight_accident_ck = $this->input->post('flight_accident_ck');
      if ($flight_accident_ck) $flight_accident_ck = 1;
      if (
        (int)($this->input->post('free_cancel') != (int)$plan['free_cancel']) ||
        ($this->input->post('annual_plan_days') != $plan['annual_plan_days']) ||
        ((int)$ad_and_d_ck != (int)$plan['ad_and_d_ck']) ||
        ($this->input->post('ad_and_d_insured') != $plan['ad_and_d_insured']) ||
        ((int)$flight_accident_ck != (int)$plan['flight_accident_ck']) ||
        ($this->input->post('flight_accident_insured') != $plan['flight_accident_insured']) ||
        ($this->input->post('trip_cancellation_ck') != $plan['trip_cancellation_ck']) ||
        ($this->input->post('trip_cancellation_insured') != $plan['trip_cancellation_insured']) ||
        ($this->input->post('questionnaire') != $plan['questionnaire']) ||
        ($this->input->post('medical_eligible1') != $plan['medical_eligible1']) ||
        ($this->input->post('medical_eligible2') != $plan['medical_eligible2']) ||
        ((int)$this->input->post('question1') != (int)$plan['question1']) ||
        ((int)$this->input->post('question2') != (int)$plan['question2']) ||
        ((int)$this->input->post('question3') != (int)$plan['question3']) ||
        ((int)$this->input->post('question4') != (int)$plan['question4']) ||
        ((int)$this->input->post('question5') != (int)$plan['question5'])
      ) {
        $this->error['error_message'] = "Plan can't be changed after plan effective";
      }
    } else {
      // before 
      if ($plan['package'] != 'single_medical_plan') {
        $ad_and_d_ck = $this->input->post('ad_and_d_ck');
        if ($ad_and_d_ck) $ad_and_d_ck = 1;
        if ($plan['ad_and_d_ck'] && (($ad_and_d_ck != $plan['ad_and_d_ck']) || ($this->input->post('ad_and_d_insured') < $plan['ad_and_d_insured']))) {
          $this->error['error_message'] = "AD & D Plan only be changed to add sum inusured";
        }

        $flight_accident_ck = $this->input->post('flight_accident_ck');
        if ($flight_accident_ck) $flight_accident_ck = 1;
        if ($plan['flight_accident_ck'] && (($flight_accident_ck != $plan['flight_accident_ck']) || ($this->input->post('flight_accident_insured') < $plan['flight_accident_insured']))) {
          $this->error['error_message'] = "Flight Accident Plan only be changed to add sum inusured";
        }

        if ($plan['trip_cancellation_ck'] && (($this->input->post('trip_cancellation_ck') != $plan['trip_cancellation_ck']) || ($this->input->post('trip_cancellation_insured') < $plan['trip_cancellation_insured']))) {
          $this->error['error_message'] = "Trip Cancellation Plan only be changed to add sum inusured";
        }
      }

      if (($plan['package'] == 'annual_plan') && ($this->input->post('annual_plan_days') < $plan['annual_plan_days'])) {
        $this->error['error_message'] = "Annual Plan can't be changed to add more days";
      }
    }
  }

  function form_valid($beuser)
  {
    $this->error = array();

    $product_short = $this->input->post('product_short');
    if (empty($product_short) || empty($this->product_model->get_product($product_short))) {
      redirect(base_url('plan'));
    }

    $nowtm = strtotime(date('Y-m-d'));
    $arrival_date = $this->input->post('arrival_date');
    $arrivaltm = strtotime($arrival_date);
		if (($product_short != 'TOP') && ($product_short != 'TOPN') && empty($arrival_date)) {	// 2015-01-01
      $this->error['error_arrival_date'] = $this->lang->line("Confirm Arrival Date");
      /*	
		} else if (($product_short == 'JFR') && ($arrivaltm < 1420070400)) {	// 2015-01-01
			$this->error['error_arrival_date'] = "Arrival Date is too early";
		*/
    }
    $effective_date = $this->input->post('effective_date');
    $effectivetm = strtotime($effective_date);
    if (empty($effective_date) || ($effectivetm < 1466555500)) {
      $this->error['error_effective_date'] = $this->lang->line("Confirm Effective Date");
    }

    if ($product_short == 'JESP') {
      if (empty($this->input->post('student_id'))) {
        $this->error['error_student_id'] = $this->lang->line("Student Name is Required");
      }
      if (empty($this->input->post('institution'))) {
        $this->error['error_institution'] = $this->lang->line("School Name is Required");
      }
    }
    if (($product_short == 'JES') || ($product_short == 'JFPL') || ($product_short == 'JFSL') || ($product_short == 'JFGD')  || ($product_short == 'TCS') || ($product_short == 'JFOS')) {
      if (empty($this->input->post('institution'))) {
        $this->error['error_institution'] = $this->lang->line("School Name is Required");
      }
    }
    if ($product_short == 'BHS') {
      if (empty($this->input->post('student_id'))) {
        $this->error['error_student_id'] = $this->lang->line("Student Name is Required");
      }
    }
    if (($product_short != 'TOP') && ($product_short != 'TOPN') && ($arrivaltm > $effectivetm)) {
      $this->error['error_effective_date'] = $this->lang->line("Arrival Date cannot be later than Effective Date");
    }
    $expiry_date = $this->input->post('expiry_date');
    $expirytm = strtotime($expiry_date);
    if (empty($expiry_date) || ($expirytm < 1466555500) || ($expirytm < $effectivetm)) {
      $this->error['error_expiry_date'] = $this->lang->line("Confirm Expiry Date");
    }
    if ((float)$this->input->post('premium') < 0.1) {
      $this->error['error_premium'] = $this->lang->line("Please check all your input fields. Premium amount can't be 0!");
    }
    if (empty($this->input->post('beneficiary'))) {
      $this->error['error_beneficiary'] = $this->lang->line("Beneficiary is Required");
    }
    $firstname = preg_replace('/[\x00-\x1F\x7F-\x9F]/u', '', $this->input->post('firstname'));
    if (empty($firstname)) {
      $this->error['error_firstname'] = $this->lang->line("Firstname is Required");
    }
    if ($firstname != $this->input->post('firstname')) {
      $this->error['error_firstname'] = $this->lang->line("No special character is allowed");
    }
    $lastname = preg_replace('/[\x00-\x1F\x7F-\x9F]/u', '', $this->input->post('lastname'));
    if (empty($lastname)) {
      $this->error['error_lastname'] = $this->lang->line("Lastname is Required");
    }
    if ($lastname != $this->input->post('lastname')) {
      $this->error['error_lastname'] = $this->lang->line("No special character is allowed");
    }
    if (empty($this->input->post('birthday'))) {
      $this->error['error_birthday'] = $this->lang->line("Birthday is Required");
    }
    if (empty($this->input->post('street_number')) || preg_match('/[^\x20-\x7f]/', $this->input->post('street_number'))) {
      $this->error['error_street_number'] = $this->lang->line("Street number is Required (No special character is allowed)");
    }
    if (empty($this->input->post('street_name')) || preg_match('/[^\x20-\x7f]/', $this->input->post('street_name'))) {
      $this->error['error_street_name'] = $this->lang->line("Street name is Required (No special character is allowed)");
    }
    if (empty($this->input->post('city')) || preg_match('/[^\x20-\x7f]/', $this->input->post('city'))) {
      $this->error['error_city'] = $this->lang->line("City Required (No special character is allowed)");
    }
    if (empty($this->input->post('postcode')) || preg_match('/[^\x20-\x7f]/', $this->input->post('postcode'))) {
      $this->error['error_postcode'] = $this->lang->line("Postcode is Required (No special character is allowed)");
    }
    if (empty($this->input->post('phone1'))) {
      $this->error['error_phone1'] = $this->lang->line("Phone1 is Required");
    }
    if (empty($this->input->post('contact_email'))) {
      $this->error['error_contact_email'] = $this->lang->line("Contact email is Required");
    }

    if (empty($this->input->post('province2'))) {
      $this->error['error_province2'] = $this->lang->line("Province is Required");
    } else {
      $user_id = $beuser['user_id'];
      $this->load->model('user_province_model');
      $user_province = $this->user_province_model->get_by_user($user_id);
      if (sizeof($user_province) > 0) {
        $my_user_province = $this->user_province_model->get_by_user_province($user_id, $this->input->post('province2'));
        if (empty($my_user_province)) {
          $this->error['error_province2'] = $this->lang->line("You don't have license to sale in this province, Please contact us for more information");
        }
      }
    }

    if (!empty($this->input->post('isfamilyplan'))) {
      $isfamilyplan = $this->input->post('isfamilyplan');
      if (empty($this->input->post('birthday_1')) || empty($this->input->post('firstname_1')) || empty($this->input->post('lastname_1'))) {
        $this->error['error_message'] = $this->lang->line("Please input family / group member information");
      }
      if ($product_short == 'TOP') {
        if (empty($this->input->post('birthday_2')) || empty($this->input->post('firstname_2')) || empty($this->input->post('lastname_2'))) {
          $this->error['error_message'] = "Minimum 3 people for family or group";
        }
        if ($isfamilyplan == 2) {
          $package = $this->input->post('package');
          if ($package != "single_medical_plan") {
            $this->error['error_message'] = "Group plans can only select 'Single medical plan'";
          }
        }
      }
    }
    if (($product_short == 'OPL') || ($product_short == 'JFVTC') || ($product_short == 'JFR')) {
      $apply_date = $this->input->post('apply_date');
      $birthday = $this->input->post('birthday');
      $days = $this->product_model->getDays($birthday, $apply_date);
      if ($days < 15) {
        $this->error['error_message'] = "Customer age must be old than 15 days " . $days . "[" . $birthday . "][" . $apply_date . "]";
      }
      if (empty($this->input->post('stable_condition'))) {
        $this->error['error_stable_condition'] = 'Please select pre-existing condition coverage';
      }

      //if ($product_short == 'JFR') {
      $stable_condition = $this->input->post('stable_condition');
      if ($stable_condition == 2) {
        $stable_condition_confirm = $this->input->post('stable_condition_confirm');
        if (empty($stable_condition_confirm)) {
          $this->error['error_stable_condition_confirm'] = $this->lang->line("You must confirm this condition for your selection.");
        }
      }
      //}

      $this->from_valid_family_member();
    } else if (($product_short == 'JUS') || ($product_short == 'NUS')) {
      if (empty($this->input->post('rate_options'))) {
        $this->error['error_rate_options'] = $this->lang->line("Please select rate options");
      }
      $skip_cnt = (empty($this->input->post('spouse'))) ? 0 : 1;
      $apply_date = $this->input->post('apply_date');
      $birthday = $this->input->post('birthday');
      $years = $this->product_model->getYears($apply_date, $birthday);
      if ($years > 69) {
        $this->error['error_message'] = $this->lang->line("Customer age must be less than 69 years old");
      } else {
        for ($i = 1; $i < 9; $i++) {
          $birthday = $this->input->post('birthday_' . $i);
          if (empty($birthday)) break;
          $years = $this->product_model->getYears($apply_date, $birthday);
          if ($years > 26) {
            if ($skip_cnt <= 0) {
              $this->error['error_message'] = $this->lang->line("Dependent children must under age 26");
            }
            $skip_cnt--;
          }
        }
      }
    } else if (($product_short == 'JES') || ($product_short == 'JFPL') || ($product_short == 'JFSL') || ($product_short == 'JFGD')  || ($product_short == 'TCS') || ($product_short == 'JFOS') || ($product_short == 'JESP') || ($product_short == 'JFE') || ($product_short == 'JFS') || ($product_short == 'BHS') || ($product_short == 'JFC') || ($product_short == 'JFP')) {
      $apply_date = $this->input->post('apply_date');
      $birthday = $this->input->post('birthday');
      $years = $this->product_model->getYears($apply_date, $birthday);
      if ($product_short == 'JFS') {
        $stable_condition_confirm = $this->input->post('stable_condition_confirm');
        if (empty($stable_condition_confirm)) {
          $this->error['error_stable_condition_confirm'] = $this->lang->line("You must confirm you known about NOT cover any Pre-Existing Medical Condition(s).");
        }
      }
      if ($years > 69) {
        $this->error['error_message'] = $this->lang->line("Customer age must be less than 69 years old");
      } else {
        for ($i = 1; $i < 9; $i++) {
          $birthday = $this->input->post('birthday_' . $i);
          if (empty($birthday)) break;
          $years = $this->product_model->getYears($apply_date, $birthday);
          if (($product_short == 'JES') || ($product_short == 'JFPL') || ($product_short == 'JESP') || ($product_short == 'JFE') || ($product_short == 'JFS') || ($product_short == 'BHS')) {
            if ($years > 59) {
              $this->error['error_message'] = $this->lang->line("All family member's age must be less than 59 years old");
              break;
            }
          } else {
            if ($years > 69) {
              $this->error['error_message'] = $this->lang->line("All family member's age must be less than 69 years old");
              break;
            }
          }
        }
      }
      $years = $this->product_model->getYears($apply_date, $this->input->post('birthday'));
      if (($product_short == 'JES') || ($product_short == 'JFPL') || ($product_short == 'JFSL') || ($product_short == 'JFGD') || ($product_short == 'TCS') || ($product_short == 'JFOS') || ($product_short == 'JESP') || ($product_short == 'JFE') || ($product_short == 'JFS') || ($product_short == 'BHS')) {
        if ($years < 4) {
          $this->error['error_message'] = $this->lang->line("Customer age must be older than 4 years old");
        } else {
          for ($i = 1; $i < 9; $i++) {
            $birthday = $this->input->post('birthday_' . $i);
            if (empty($birthday)) break;
            $years = $this->product_model->getYears($apply_date, $birthday);
            if ($years < 4) {
              $this->error['error_message'] = $this->lang->line("All family member's age must be older than 4 years old");
              break;
            }
          }
        }
      }
    } else if (($product_short == 'TOP') || ($product_short == 'TOPN')) {
      if ($product_short == 'TOPN') {
        $stable_condition_confirm = $this->input->post('stable_condition_confirm');
        if (empty($stable_condition_confirm)) {
          $this->error['error_stable_condition_confirm'] = $this->lang->line("You must confirm this condition for your selection.");
        }
      }
      $tdata = $this->product_model->get_top_premium($this->input->post());
      $ipremium = (float)$this->input->post('premium');
      $tpremium = (float)$tdata['premium'];
      if (empty($tdata['status']) || ($tdata['status'] != 'OK') || (abs($ipremium - $tpremium) > 0.001)) {
        $this->error['error_message'] = $this->lang->line("Premium has been changed, Please confirm and submit again");
      }
    }

    return empty($this->error);
  }

  function verify_claims($plan_id, $beuser)
  {
    $plan = $this->plan_model->get_plan_by_id($plan_id);

    $old_claim_flag = $plan['claim_flag'];
    $new_claim_flag = 0;

    $customers = $this->plan_model->get_plan_customers_by_id($plan_id);
    foreach ($customers as $customer) {
      if (0) { // Switch to 1 on product XXXXXXXXXXXXXXXXXXXXXXXXX
      $vrecords = $this->plan_model->verify_customer($customer['firstname'], $customer['lastname'], $customer['birthday']);
      $claim_amount = 0;
      $case_amount = 0;
      if ($vrecords['status'] == 'OK') {
        foreach ($vrecords['cases'] as $case) {
          $case_amount += (float)$case['amount'];
        }
        foreach ($vrecords['claims'] as $claim) {
          $claim_amount += (float)$claim['amount'];
        }
      }
      if (empty($claim_amount) && empty($case_amount)) {
        // continue check next customer
        continue;
      } else if (($claim_amount <= 2500) && ($case_amount <= 2500)) {
        $plan = $this->plan_model->update($plan_id, array('claim_flag' => 1));
        // $this->error['error_claim'] = "Warning: The insured(s) have had previous claim(s). Please check the policy eligibility and any pre-existing conditions with insured(s). " . $customer['firstname'] . " " . $customer['lastname'] . "(" . $customer['birthday'] . ")";
      } else /* if (($claim_amount > 2000) || ($case_amount > 2000)) */ {
        if ($plan["claim_allow_by"] < 1) {
          $plan = $this->plan_model->update($plan_id, array('claim_flag' => 2));
          $this->error['error_claim'] = 'The insured may have a previous claim that is affecting the policy issuance or renewal. Please contact JF staff for further assistance 905-707-1512';
          break;
        }
      }
      } else {
      $vrecords = $this->plan_model->verify_customer_block($customer['firstname'], $customer['lastname'], $customer['birthday']);
      if ($vrecords['status'] == 'OK') {
        if ($new_claim_flag < intval($vrecords['isblocked']))  {
          $new_claim_flag = intval($vrecords['isblocked']);
          $this->plan_model->update($plan_id, array('claim_flag' => $new_claim_flag));
          if ($new_claim_flag == 2) {
            // $this->error['error_claim'] = 'The insured ('.$customer['firstname'].' '.$customer['lastname'].'; dob:'.$customer['birthday'].') is blocked the policy issuance or renewal. Please contact JF staff for further assistance 905-707-1512';
            break;
          }
        }
      }
      }
    }
    if (0) { // Switch to 1 on product XXXXXXXXXXXXXXXXXXXXXXXXX
    if (($old_claim_flag == 2) && ($new_claim_flag == 0)) {
      // Unblocked
      $this->plan_model->update($plan_id, array('claim_flag' => 0));
    }
    } else { //XXXXXXXXXXXXXXX
      if ($new_claim_flag == 1) {
        // Blocked with condition
        $this->error['error_claim'] = 'The insured may have a previous claim that is affecting the policy issuance or renewal. Please contact JF staff for further assistance 905-707-1512';
        if ($beuser["user_group_id"] < 100) {
          $this->error['error_claim'] = 'The insured may have a previous claim that is on blocking with condition.';
        }
      } else if ($new_claim_flag == 2) {
        // Blocked with condition
        $this->error['error_claim'] = 'The insured may have a previous claim that is affecting the policy issuance or renewal. Please contact JF staff for further assistance 905-707-1512';
      }
    }
  }

  function form($plan = array())
  {
    $beuser = $this->func_model->verify_login(TRUE, TRUE);
    $this->load->model('customer_model');

    $this->load->model('status_model');
    $this->load->model('product_model');
    $this->load->model('plan_model');
    $this->load->model('payment_model');
    $this->load->model("monthly_payment_model");

    if ($this->session->userdata('fromsekey')) {
      redirect('user/login');
    }
    $max_plan_count = $this->plan_model->get_today_plan_counts($beuser['user_id']);
    if ($max_plan_count >= 60) {
      show_error("You have reached the maximum number of plans for today. Please contact JF staff for further assistance 905-707-1512");
    }

    $this->error = array();
    $post = $this->input->post();
    if (!empty($post)) {
      $this->error = $this->plan_model->verify_date($post);
    }
    if ($this->input->post('submit') && empty($this->error) && $this->form_valid($beuser)) {
      $plan_id = $this->input->post('plan_id');

      if (empty($plan_id)) {
        if ($post['product_short'] == 'TOPN') {
          if (empty($post["sum_insured"])) {
            $post["sum_insured"] = 1000000;
          }
        }
        $plan_id = $this->plan_model->add($post);
        if ($plan_id) {
          $plan = $this->plan_model->get_plan_by_id($plan_id);
          $para = array(
            'plan_id' => $plan_id,
            'customer_id' => $plan['customer_id'],
            'payment_id' => 0,
            'message' => $this->plan_model->logstr,
            'systemlog' => $this->plan_model->sqlstr
          );
          $this->log_model->activity('plan', $para);
        }
      } else {
        $planold = $this->plan_model->get_plan_by_id($plan_id);
        $new_status_id = $this->input->post('status_id');
        if (($planold['status_id'] >= 2) && ($new_status_id < 2)) {
          // This is second tab or windows, no change
          redirect("plan/term/" . $plan_id);
        }
        if (($planold['product_short'] == 'TOP') || ($planold['product_short'] == 'TOPN')) {
          if (!empty($planold) && ($planold['status_id'] >= 2) && ($beuser['user_group_id'] > 100)) {
            redirect("plan/term/" . $plan_id);
          } else {
            $this->top_update_valid($planold, $beuser);
          }
        }
        if (empty($this->error)) {
          $this->error = $this->product_model->verify_change($planold, $post);
        }
        if (empty($this->error)) {
          $plan_id = $this->plan_model->update($plan_id, $post, array('isfamilyplan' => 1, 'holiday_rate' => 1, 'spouse' => 1));
          if ($plan_id) {
            $plan = $this->plan_model->get_plan_by_id($plan_id);
            if ($plan["monthlypay"]) {
              if ($planold["effective_date"] != $plan["effective_date"]) {
                $this->monthly_payment_model->change_effective_date($plan_id, $plan["effective_date"]);
                if ($plan["effective_date"] == date("Y-m-d")) {
                  if ($pay = $this->monthly_payment_model->plan_today_payments($plan_id)) {
                    $this->load->model('bambora_model');
                    if ($errmsg = $this->bambora_model->do_payment($pay["monthly_payment_id"])) {
                      $this->error["error_message"] = $errmsg;
                    }
                  }
                }
              }
              if ($this->plan_model->logstr) {
								$newpremium = round(floatval($plan['premium']),2);
								$oldpremium = round(floatval($planold['premium']),2);
                if (($newpremium == $oldpremium) && ($plan['status_id'] == Plan_model::CHANGED)) {
                  $this->load->model("plan_history_model");
                  $this->plan_history_model->add($plan_id, Plan_model::ADJUST);
                  $this->plan_model->update($plan_id, ['status_id' => Plan_model::PAID]);
                  $plan["status_id"] = Plan_model::PAID;
                  $this->plan_history_model->add($plan_id, Plan_model::PAID);
                }
              }
            }
            $para = array(
              'plan_id' => $plan_id,
              'customer_id' => $plan['customer_id'],
              'payment_id' => 0,
              'message' => $this->plan_model->logstr,
              'systemlog' => $this->plan_model->sqlstr
            );
            $this->log_model->activity('plan', $para);

            if ((($planold['product_short'] == 'OPL') || ($planold['product_short'] == 'JFVTC') || ($planold['product_short'] == 'JFR')) && ((($planold['sum_insured'] >= 100000) && ($planold['totaldays'] >= 365)) || (($plan['sum_insured'] >= 100000) && ($plan['totaldays'] >= 365)))) {
              if (($plan['sum_insured'] >= 100000) && ($plan['totaldays'] >= 365)) {
                if (($planold['effective_date'] != $plan['effective_date']) || ($planold['totaldays'] != $plan['totaldays']) || ($planold['premium'] != $plan['premium']) || ($planold['expiry_date'] != $plan['expiry_date'])) {
                  // Super visa changed effective date
                  $this->payment_model->adjust_commission_added_date($plan_id, $plan['effective_date'], FALSE);
                  $para = array(
                    'plan_id' => $plan_id,
                    'customer_id' => $plan['customer_id'],
                    'payment_id' => $plan['commission_payment_id'],
                    'message' => $this->payment_model->logstr,
                    'systemlog' => $this->payment_model->sqlstr
                  );
                  $this->log_model->activity('plan', $para);
                }
              } else {
                // No more super visa, change payment data to today
                $this->payment_model->adjust_commission_added_date($plan_id, date('Y-m-d'), FALSE);
                $para = array(
                  'plan_id' => $plan_id,
                  'customer_id' => $plan['customer_id'],
                  'payment_id' => $plan['commission_payment_id'],
                  'message' => $this->payment_model->logstr,
                  'systemlog' => $this->payment_model->sqlstr
                );
                $this->log_model->activity('plan', $para);
              }
            }
          }
        }
      }
      if (empty($this->error)) {
        if ($plan_id) {
          $this->verify_claims($plan_id, $beuser);
        }
      }
      if (empty($this->error)) {
        if ($plan_id) {
          redirect("plan/term/" . $plan_id);
        }
      }
    } else if (isset($plan['plan_id'])) {
      $plan_id = $plan['plan_id'];
      $customer = array();
      $customers = array();
      $plan = $this->plan_model->get_plan_by_id($plan['plan_id']);
      if ($plan) {
        $customer = $this->customer_model->get_customer_by_id($plan['customer_id']);
        if ($customer) {
          $customers = $this->customer_model->get_customer_by_parent_id($plan['customer_id']);
        }
      }
    } else {
      $plan_id = 0;
      // For renewal plan
      $customer = array();
      $customers = array();
      if (!empty($plan['customer_id'])) {
        $customer = $this->customer_model->get_customer_by_id($plan['customer_id']);
        if ($customer) {
          $customers = $this->customer_model->get_customer_by_parent_id($plan['customer_id']);
        }
      }
    }
    $data = $this->error;
    if (!empty($this->error["error_message"])) {
      $data["error_message"] = $this->error["error_message"];
    }
    if ($this->input->post('plan_id')) {
      $data['plan_id'] = $this->input->post('plan_id');
    } else if (isset($plan['plan_id'])) {
      $data['plan_id'] = $plan['plan_id'];
    } else {
      $data['plan_id'] = 0;
    }
    $data['policy'] = '';
    if (empty($plan) && $data['plan_id']) {
      $plan = $this->plan_model->get_plan_by_id($data['plan_id']);
    }
    if ($plan && isset($plan['status_id']) && ($plan['status_id'] == 1)) {
      $this->verify_claims($data['plan_id'], $beuser);
      $plan = $this->plan_model->get_plan_by_id($data['plan_id']);
      if (!empty($this->error['error_claim'])) {
        $data["error_claim"] = $this->error["error_claim"];
      }
    }

    if ($plan && isset($plan['status_id']) && ($plan['status_id'] > 1) && ($plan['claim_flag'] < 1) && $this->session->userdata('vsuser')) {
      // user can't change anything after sold
      redirect('plan/detail/' . $plan['plan_id']);
    }

    if ($plan && isset($plan['policy'])) {
      $data['policy'] = $plan['policy'];
    }

    if ($this->input->post('product_short')) {
      $data['product_short'] = $this->input->post('product_short');
    } else if (isset($plan['product_short'])) {
      $data['product_short'] = $plan['product_short'];
    } else {
      redirect(base_url('plan'));
    }

    if ($this->input->post('user_id')) {
      $data['user_id'] = $this->input->post('user_id');
    } else if (isset($plan['user_id'])) {
      $data['user_id'] = $plan['user_id'];
    } else {
      $data['user_id'] = $beuser['user_id'];
    }
    $data['beuser_user_id'] = $beuser['user_id'];

    if ($this->input->post('status_id')) {
      $data['status_id'] = $this->input->post('status_id');
    } else if (isset($plan['status_id'])) {
      $data['status_id'] = $plan['status_id'];
    } else {
      $data['status_id'] = 1;
    }
    if ($this->input->post('apply_date')) {
      $data['apply_date'] = $this->input->post('apply_date');
    } else if (isset($plan['apply_date'])) {
      $data['apply_date'] = $plan['apply_date'];
    } else {
      $data['apply_date'] = date("Y-m-d");
    }
    if ($this->input->post('arrival_date')) {
      $data['arrival_date'] = $this->input->post('arrival_date');
    } else if (isset($plan['arrival_date'])) {
      $data['arrival_date'] = $plan['arrival_date'];
    } else {
      $data['arrival_date'] = '';
    }
    if ($this->input->post('effective_date')) {
      $data['effective_date'] = $this->input->post('effective_date');
    } else if (isset($plan['effective_date'])) {
      $data['effective_date'] = $plan['effective_date'];
    } else {
      $data['effective_date'] = '';
    }
    if ($this->input->post('expiry_date')) {
      $data['expiry_date'] = $this->input->post('expiry_date');
    } else if (isset($plan['expiry_date'])) {
      $data['expiry_date'] = $plan['expiry_date'];
    } else {
      $data['expiry_date'] = '';
    }
    if ($this->input->post('beneficiary')) {
      $data['beneficiary'] = $this->input->post('beneficiary');
    } else if (isset($plan['beneficiary'])) {
      $data['beneficiary'] = $plan['beneficiary'];
    } else {
      $data['beneficiary'] = '';
    }
    if ($this->input->post('batch_number')) {
      $data['batch_number'] = $this->input->post('batch_number');
    } else if (isset($plan['batch_number'])) {
      $data['batch_number'] = $plan['batch_number'];
    } else {
      $data['batch_number'] = 0;
    }
    if ($this->input->post('isfamilyplan')) {
      $data['isfamilyplan'] = $this->input->post('isfamilyplan');
    } else if (isset($plan['isfamilyplan'])) {
      $data['isfamilyplan'] = $plan['isfamilyplan'];
    } else {
      $data['isfamilyplan'] = 0;
    }
    if ($this->input->post('sum_insured')) {
      $data['sum_insured'] = $this->input->post('sum_insured');
    } else if (isset($plan['sum_insured'])) {
      $data['sum_insured'] = $plan['sum_insured'];
    } else {
      $data['sum_insured'] = 0;
    }
    if ($this->input->post('premium')) {
      $data['premium'] = $this->input->post('premium');
      if (($data['product_short'] == 'TOP') || ($data['product_short'] == 'TOPN')) {
        $tdata = $this->product_model->get_top_premium($this->input->post());
        if (empty($tdata['status']) || ($tdata['status'] != 'OK')) {
          $data['premium'] = $tdata['premium'];
        }
      }
    } else if (isset($plan['premium'])) {
      $data['premium'] = $plan['premium'];
    } else {
      $data['premium'] = 0;
    }
    if ($this->input->post('tax')) {
      $data['tax'] = $this->input->post('tax');
    } else if (isset($plan['tax'])) {
      $data['tax'] = $plan['tax'];
    } else {
      $data['tax'] = 0;
    }

    if ($this->input->post('student_id')) {
      $data['student_id'] = $this->input->post('student_id');
    } else if (isset($plan['student_id'])) {
      $data['student_id'] = $plan['student_id'];
    } else {
      $data['student_id'] = '';
    }
    if ($this->input->post('institution_addr')) {
      $data['institution_addr'] = $this->input->post('institution_addr');
    } else if (isset($plan['institution_addr'])) {
      $data['institution_addr'] = $plan['institution_addr'];
    } else {
      $data['institution_addr'] = '';
    }
    if ($this->input->post('institution')) {
      $data['institution'] = $this->input->post('institution');
    } else if (isset($plan['institution'])) {
      $data['institution'] = $plan['institution'];
    } else {
      $data['institution'] = '';
    }
    if ($this->input->post('institution_phone')) {
      $data['institution_phone'] = $this->input->post('institution_phone');
    } else if (isset($plan['institution_phone'])) {
      $data['institution_phone'] = $plan['institution_phone'];
    } else {
      $data['institution_phone'] = '';
    }

    if ($this->input->post('stable_condition')) {
      $data['stable_condition'] = $this->input->post('stable_condition');
    } else if (isset($plan['stable_condition'])) {
      $data['stable_condition'] = $plan['stable_condition'];
    } else {
      $data['stable_condition'] = 0;
    }
    if ($this->input->post('stable_condition_confirm')) {
      $data['stable_condition_confirm'] = $this->input->post('stable_condition_confirm');
    } else if (isset($plan['stable_condition_confirm'])) {
      $data['stable_condition_confirm'] = $plan['stable_condition_confirm'];
    } else {
      $data['stable_condition_confirm'] = 0;
    }

    if ($this->input->post('rate_options')) {
      $data['rate_options'] = $this->input->post('rate_options');
    } else if (isset($plan['rate_options'])) {
      $data['rate_options'] = $plan['rate_options'];
    } else {
      $data['rate_options'] = 0;
    }
    if ($this->input->post('holiday_rate')) {
      $data['holiday_rate'] = $this->input->post('holiday_rate');
    } else if (isset($plan['holiday_rate'])) {
      $data['holiday_rate'] = $plan['holiday_rate'];
    } else {
      $data['holiday_rate'] = 0;
    }
    if ($this->input->post('spouse')) {
      $data['spouse'] = $this->input->post('spouse');;
    } else if (isset($plan['spouse'])) {
      $data['spouse'] = $plan['spouse'];
    } else {
      $data['spouse'] = 0;
    }
    if ($this->input->post('deductible_amount')) {
      $data['deductible_amount'] = $this->input->post('deductible_amount');
    } else if (isset($plan['deductible_amount'])) {
      $data['deductible_amount'] = $plan['deductible_amount'];
    } else {
      if (($data['product_short'] == 'NUS') || ($data['product_short'] == 'JUS')) {
        $data['deductible_amount'] = 100;
      } else {
        $data['deductible_amount'] = '';
      }
    }
    if ($this->input->post('totaldays')) {
      $data['totaldays'] = $this->input->post('totaldays');
    } else if (isset($plan['totaldays'])) {
      $data['totaldays'] = $plan['totaldays'];
    } else {
      $data['totaldays'] = '';
    }
    if ($this->input->post('dailyrate')) {
      $data['dailyrate'] = $this->input->post('dailyrate');
    } else if (isset($plan['dailyrate'])) {
      $data['dailyrate'] = $plan['dailyrate'];
    } else {
      $data['dailyrate'] = '';
    }
    if ($this->input->post('totalyears')) {
      $data['totalyears'] = $this->input->post('totalyears');
    } else if (isset($plan['totalyears'])) {
      $data['totalyears'] = $plan['totalyears'];
    } else {
      $data['totalyears'] = '';
    }
    if ($this->input->post('customer_id')) {
      $data['customer_id'] = $this->input->post('customer_id');
    } else if (isset($plan['customer_id'])) {
      $data['customer_id'] = $plan['customer_id'];
    } else {
      $data['customer_id'] = 0;
    }
    if ($this->input->post('firstname')) {
      $data['firstname'] = $this->input->post('firstname');
    } else if (isset($customer['firstname'])) {
      $data['firstname'] = $customer['firstname'];
    } else if (isset($plan['firstname'])) {
      $data['firstname'] = $plan['firstname'];
    } else {
      $data['firstname'] = '';
    }
    if ($this->input->post('lastname')) {
      $data['lastname'] = $this->input->post('lastname');
    } else if (isset($customer['lastname'])) {
      $data['lastname'] = $customer['lastname'];
    } else if (isset($plan['lastname'])) {
      $data['lastname'] = $plan['lastname'];
    } else {
      $data['lastname'] = '';
    }
    if ($this->input->post('birthday')) {
      $data['birthday'] = $this->input->post('birthday');
    } else if (isset($customer['birthday'])) {
      $data['birthday'] = $customer['birthday'];
    } else if (isset($plan['birthday'])) {
      $data['birthday'] = $plan['birthday'];
    } else {
      $data['birthday'] = '';
    }
    if ($this->input->post('gender')) {
      $data['gender'] = $this->input->post('gender');
    } else if (isset($customer['gender'])) {
      $data['gender'] = $customer['gender'];
    } else if (isset($plan['gender'])) {
      $data['gender'] = $plan['gender'];
    } else {
      $data['gender'] = 'M';
    }
    if (($data['product_short'] == 'TOP') || ($data['product_short'] == 'TOPN')) {
      $max_member = 25;
    } else {
      $max_member = 9;
    }
    $data['max_member'] = $max_member;
    $data['cur_max_member'] = 0;
    for ($i = 1; $i < $max_member; $i++) {
      if ($this->input->post('customer_id_' . $i)) {
        $data['customer_id_' . $i] = $this->input->post('customer_id_' . $i);
      } else if (isset($customers[$i - 1]) && isset($customers[$i - 1]['customer_id'])) {
        $data['customer_id_' . $i] = $customers[$i - 1]['customer_id'];
      } else {
        $data['customer_id_' . $i] = 0;
      }
      if ($this->input->post('firstname_' . $i)) {
        $data['firstname_' . $i] = $this->input->post('firstname_' . $i);
      } else if (isset($customers[$i - 1]) && isset($customers[$i - 1]['firstname'])) {
        $data['firstname_' . $i] = $customers[$i - 1]['firstname'];
      } else if (isset($plan['firstname_' . $i])) {
        $data['firstname_' . $i] = $plan['firstname_' . $i];
      } else {
        $data['firstname_' . $i] = '';
      }
      if ($this->input->post('lastname_' . $i)) {
        $data['lastname_' . $i] = $this->input->post('lastname_' . $i);
      } else if (isset($customers[$i - 1]) && isset($customers[$i - 1]['lastname'])) {
        $data['lastname_' . $i] = $customers[$i - 1]['lastname'];
      } else if (isset($plan['lastname_' . $i])) {
        $data['lastname_' . $i] = $plan['lastname_' . $i];
      } else {
        $data['lastname_' . $i] = '';
      }
      if ($this->input->post('birthday_' . $i)) {
        $data['birthday_' . $i] = $this->input->post('birthday_' . $i);
      } else if (isset($customers[$i - 1]) && isset($customers[$i - 1]['birthday'])) {
        $data['birthday_' . $i] = $customers[$i - 1]['birthday'];
      } else if (isset($plan['birthday_' . $i])) {
        $data['birthday_' . $i] = $plan['birthday_' . $i];
      } else {
        $data['birthday_' . $i] = '';
      }
      if (!empty($data['birthday_' . $i])) {
        $data['cur_max_member'] += 1;
      }
      if ($this->input->post('relationship_' . $i)) {
        $data['relationship_' . $i] = $this->input->post('relationship_' . $i);
      } else if (isset($customers[$i - 1]) && isset($customers[$i - 1]['relationship'])) {
        $data['relationship_' . $i] = $customers[$i - 1]['relationship'];
      } else if (isset($plan['relationship_' . $i])) {
        $data['relationship_' . $i] = $plan['relationship_' . $i];
      } else {
        $data['relationship_' . $i] = '';
      }
      if ($this->input->post('gender_' . $i)) {
        $data['gender_' . $i] = $this->input->post('gender_' . $i);
      } else if (isset($customers[$i - 1]) && isset($customers[$i - 1]['gender'])) {
        $data['gender_' . $i] = $customers[$i - 1]['gender'];
      } else if (isset($plan['gender_' . $i])) {
        $data['gender_' . $i] = $plan['gender_' . $i];
      } else {
        $data['gender_' . $i] = 'M';
      }
    }
    if ($this->input->post('street_number')) {
      $data['street_number'] = $this->input->post('street_number');
    } else if (isset($plan['street_number'])) {
      $data['street_number'] = $plan['street_number'];
    } else {
      $data['street_number'] = '';
    }
    if ($this->input->post('street_name')) {
      $data['street_name'] = $this->input->post('street_name');
    } else if (isset($plan['street_name'])) {
      $data['street_name'] = $plan['street_name'];
    } else {
      $data['street_name'] = '';
    }
    if ($this->input->post('suite_number')) {
      $data['suite_number'] = $this->input->post('suite_number');
    } else if (isset($plan['suite_number'])) {
      $data['suite_number'] = $plan['suite_number'];
    } else {
      $data['suite_number'] = '';
    }
    if ($this->input->post('city')) {
      $data['city'] = $this->input->post('city');
    } else if (isset($plan['city'])) {
      $data['city'] = $plan['city'];
    } else {
      $data['city'] = '';
    }
    if ($this->input->post('province2')) {
      $data['province2'] = $this->input->post('province2');
    } else if (isset($plan['province2'])) {
      $data['province2'] = $plan['province2'];
    } else {
      $data['province2'] = 'ON';
    }
    if ($this->input->post('country2')) {
      $data['country2'] = $this->input->post('country2');
    } else if (isset($plan['country2'])) {
      $data['country2'] = $plan['country2'];
    } else {
      $data['country2'] = 'CA';
    }
    if (empty($data['province2'])) {
      $data['province2'] = 'ON';
      $data['country2'] = 'CA';
    }
    if (empty($data['country2'])) {
      $data['country2'] = 'CA';
    }
    if ($this->input->post('postcode')) {
      $data['postcode'] = $this->input->post('postcode');
    } else if (isset($plan['postcode'])) {
      $data['postcode'] = $plan['postcode'];
    } else {
      $data['postcode'] = '';
    }
    if ($this->input->post('phone1')) {
      $data['phone1'] = $this->input->post('phone1');
    } else if (isset($plan['phone1'])) {
      $data['phone1'] = $plan['phone1'];
    } else {
      $data['phone1'] = '';
    }
    if ($this->input->post('phone2')) {
      $data['phone2'] = $this->input->post('phone2');
    } else if (isset($plan['phone2'])) {
      $data['phone2'] = $plan['phone2'];
    } else {
      $data['phone2'] = '';
    }
    if ($this->input->post('contact_email')) {
      $data['contact_email'] = $this->input->post('contact_email');
    } else if (isset($plan['contact_email'])) {
      $data['contact_email'] = $plan['contact_email'];
    } else {
      $data['contact_email'] = '';
    }
    if ($this->input->post('contact_phone')) {
      $data['contact_phone'] = $this->input->post('contact_phone');
    } else if (isset($plan['contact_phone'])) {
      $data['contact_phone'] = $plan['contact_phone'];
    } else {
      $data['contact_phone'] = '';
    }
    if ($this->input->post('contact_language')) {
      $data['contact_language'] = $this->input->post('contact_language');
    } else if (isset($plan['contact_language'])) {
      $data['contact_language'] = $plan['contact_language'];
    } else {
      $data['contact_language'] = '';
    }
    if ($this->input->post('residence')) {
      $data['residence'] = $this->input->post('residence');
    } else if (isset($plan['residence'])) {
      $data['residence'] = $plan['residence'];
    } else {
      $data['residence'] = '';
    }
    if ($this->input->post('note')) {
      $data['note'] = $this->input->post('note');
    } else if (isset($plan['note'])) {
      $data['note'] = $plan['note'];
    } else {
      $data['note'] = '';
    }
    if (isset($plan['claim_flag'])) {
      $data['claim_flag'] = $plan['claim_flag'];
    } else {
      $data['claim_flag'] = 0;
    }
    if ($this->input->post('claim_allow_by')) {
      $data['claim_allow_by'] = $this->input->post('claim_allow_by');
    } else if (isset($plan['claim_allow_by'])) {
      $data['claim_allow_by'] = $plan['claim_allow_by'];
    } else {
      $data['claim_allow_by'] = '';
    }
    if ($this->input->post('claim_allow_note')) {
      $data['claim_allow_note'] = $this->input->post('claim_allow_note');
    } else if (isset($plan['claim_allow_note'])) {
      $data['claim_allow_note'] = $plan['claim_allow_note'];
    } else {
      $data['claim_allow_note'] = '';
    }
    if (isset($plan['free_cancel'])) {
      $data['free_cancel'] = $plan['free_cancel'];
    } else {
      $data['free_cancel'] = '';
    }

    // For TOP plan
    if ($this->input->post('ad_and_d_ck')) {
      $data['ad_and_d_ck'] = 1;
    } else if (isset($plan['ad_and_d_ck'])) {
      $data['ad_and_d_ck'] = $plan['ad_and_d_ck'];
    } else {
      $data['ad_and_d_ck'] = 0;
    }
    if ($this->input->post('ad_and_d_insured')) {
      $data['ad_and_d_insured'] = $this->input->post('ad_and_d_insured');
    } else if (isset($plan['ad_and_d_insured'])) {
      $data['ad_and_d_insured'] = $plan['ad_and_d_insured'];
    } else {
      $data['ad_and_d_insured'] = 0;
    }
    if ($this->input->post('flight_accident_ck')) {
      $data['flight_accident_ck'] = 1;
    } else if (isset($plan['flight_accident_ck'])) {
      $data['flight_accident_ck'] = $plan['flight_accident_ck'];
    } else {
      $data['flight_accident_ck'] = 0;
    }
    if ($this->input->post('flight_accident_insured')) {
      $data['flight_accident_insured'] = $this->input->post('flight_accident_insured');
    } else if (isset($plan['flight_accident_insured'])) {
      $data['flight_accident_insured'] = $plan['flight_accident_insured'];
    } else {
      $data['flight_accident_insured'] = 0;
    }
    if ($this->input->post('trip_cancellation_ck')) {
      $data['trip_cancellation_ck'] = 1;
    } else if (isset($plan['trip_cancellation_ck'])) {
      $data['trip_cancellation_ck'] = $plan['trip_cancellation_ck'];
    } else {
      $data['trip_cancellation_ck'] = 0;
    }
    if ($this->input->post('trip_cancellation_insured')) {
      $data['trip_cancellation_insured'] = $this->input->post('trip_cancellation_insured');
    } else if (isset($plan['trip_cancellation_insured'])) {
      $data['trip_cancellation_insured'] = $plan['trip_cancellation_insured'];
    } else {
      $data['trip_cancellation_insured'] = '0';
    }
    if ($this->input->post('package')) {
      $data['package'] = $this->input->post('package');
    } else if (isset($plan['package'])) {
      $data['package'] = $plan['package'];
    } else {
      $data['package'] = '';
    }
    if ($this->input->post('annual_plan_days')) {
      $data['annual_plan_days'] = $this->input->post('annual_plan_days');
    } else if (isset($plan['annual_plan_days'])) {
      $data['annual_plan_days'] = $plan['annual_plan_days'];
    } else {
      $data['annual_plan_days'] = '0';
    }
    if ($this->input->post('free_cancel')) {
      $data['free_cancel'] = 1;
    } else if (isset($plan['free_cancel'])) {
      $data['free_cancel'] = $plan['free_cancel'];
    } else {
      $data['free_cancel'] = 0;
    }
    if ($this->input->post('questionnaire')) {
      $data['questionnaire'] = $this->input->post('questionnaire');
    } else if (isset($plan['questionnaire'])) {
      $data['questionnaire'] = $plan['questionnaire'];
    } else {
      $data['questionnaire'] = '0';
    }
    if ($this->input->post('medical_eligible1')) {
      $data['medical_eligible1'] = $this->input->post('medical_eligible1');
    } else if (isset($plan['medical_eligible1'])) {
      $data['medical_eligible1'] = $plan['medical_eligible1'];
    } else {
      $data['medical_eligible1'] = '';
    }
    if ($this->input->post('medical_eligible2')) {
      $data['medical_eligible2'] = $this->input->post('medical_eligible2');
    } else if (isset($plan['medical_eligible2'])) {
      $data['medical_eligible2'] = $plan['medical_eligible2'];
    } else {
      $data['medical_eligible2'] = '';
    }
    if ($this->input->post('question1')) {
      $data['question1'] = $this->input->post('question1');
    } else if (isset($plan['question1'])) {
      $data['question1'] = $plan['question1'];
    } else {
      $data['question1'] = '0';
    }
    if ($this->input->post('question1_lung')) {
      $data['question1_lung'] = $this->input->post('question1_lung');
    } else if (isset($plan['question1_lung'])) {
      $data['question1_lung'] = $plan['question1_lung'];
    } else {
      $data['question1_lung'] = '0';
    }
    if ($this->input->post('question1_diabets')) {
      $data['question1_diabets'] = $this->input->post('question1_diabets');
    } else if (isset($plan['question1_diabets'])) {
      $data['question1_diabets'] = $plan['question1_diabets'];
    } else {
      $data['question1_diabets'] = '0';
    }
    if ($this->input->post('question1_heart')) {
      $data['question1_heart'] = $this->input->post('question1_heart');
    } else if (isset($plan['question1_heart'])) {
      $data['question1_heart'] = $plan['question1_heart'];
    } else {
      $data['question1_heart'] = '0';
    }
    if ($this->input->post('question2')) {
      $data['question2'] = $this->input->post('question2');
    } else if (isset($plan['question2'])) {
      $data['question2'] = $plan['question2'];
    } else {
      $data['question2'] = '0';
    }
    if ($this->input->post('question3')) {
      $data['question3'] = $this->input->post('question3');
    } else if (isset($plan['question3'])) {
      $data['question3'] = $plan['question3'];
    } else {
      $data['question3'] = '0';
    }
    if ($this->input->post('question3_bowel')) {
      $data['question3_bowel'] = $this->input->post('question3_bowel');
    } else if (isset($plan['question3_bowel'])) {
      $data['question3_bowel'] = $plan['question3_bowel'];
    } else {
      $data['question3_bowel'] = '';
    }
    if ($this->input->post('question3_cancer')) {
      $data['question3_cancer'] = $this->input->post('question3_cancer');
    } else if (isset($plan['question3_cancer'])) {
      $data['question3_cancer'] = $plan['question3_cancer'];
    } else {
      $data['question3_cancer'] = '';
    }
    if ($this->input->post('question3_diabetes')) {
      $data['question3_diabetes'] = $this->input->post('question3_diabetes');
    } else if (isset($plan['question3_diabetes'])) {
      $data['question3_diabetes'] = $plan['question3_diabetes'];
    } else {
      $data['question3_diabetes'] = '';
    }
    if ($this->input->post('question3_diverticu')) {
      $data['question3_diverticu'] = $this->input->post('question3_diverticu');
    } else if (isset($plan['question3_diverticu'])) {
      $data['question3_diverticu'] = $plan['question3_diverticu'];
    } else {
      $data['question3_diverticu'] = '';
    }
    if ($this->input->post('question3_gerd')) {
      $data['question3_gerd'] = $this->input->post('question3_gerd');
    } else if (isset($plan['question3_gerd'])) {
      $data['question3_gerd'] = $plan['question3_gerd'];
    } else {
      $data['question3_gerd'] = '';
    }
    if ($this->input->post('question3_heart')) {
      $data['question3_heart'] = $this->input->post('question3_heart');
    } else if (isset($plan['question3_heart'])) {
      $data['question3_heart'] = $plan['question3_heart'];
    } else {
      $data['question3_heart'] = '';
    }
    if ($this->input->post('question3_hyper')) {
      $data['question3_hyper'] = $this->input->post('question3_hyper');
    } else if (isset($plan['question3_hyper'])) {
      $data['question3_hyper'] = $plan['question3_hyper'];
    } else {
      $data['question3_hyper'] = '';
    }
    if ($this->input->post('question3_kidney')) {
      $data['question3_kidney'] = $this->input->post('question3_kidney');
    } else if (isset($plan['question3_kidney'])) {
      $data['question3_kidney'] = $plan['question3_kidney'];
    } else {
      $data['question3_kidney'] = '';
    }
    if ($this->input->post('question3_lung')) {
      $data['question3_lung'] = $this->input->post('question3_lung');
    } else if (isset($plan['question3_lung'])) {
      $data['question3_lung'] = $plan['question3_lung'];
    } else {
      $data['question3_lung'] = '';
    }
    if ($this->input->post('question3_peptic')) {
      $data['question3_peptic'] = $this->input->post('question3_peptic');
    } else if (isset($plan['question3_peptic'])) {
      $data['question3_peptic'] = $plan['question3_peptic'];
    } else {
      $data['question3_peptic'] = '';
    }

    if ($this->input->post('question4')) {
      $data['question4'] = $this->input->post('question4');
    } else if (isset($plan['question4'])) {
      $data['question4'] = $plan['question4'];
    } else {
      $data['question4'] = '0';
    }
    if ($this->input->post('question5')) {
      $data['question5'] = $this->input->post('question5');
    } else if (isset($plan['question5'])) {
      $data['question5'] = $plan['question5'];
    } else {
      $data['question5'] = '0';
    }
    if ($plan && isset($plan["plan_id"])) {
      $data['plan'] = $plan;
    }

    $data['show_history'] = 0;
    if (empty($data['plan_id'])) {
      $data['submit'] = $this->lang->line("Next");
      $data['p_header'] = $this->lang->line("New Policy");
    } else {
      $data['p_header'] = $this->lang->line("Edit Policy");
      $data['submit'] = $this->lang->line("Update Policy");
      if ($beuser['user_group_id'] < 100) {
        $this->load->model('payment_model');
        $data['show_history'] = 1;
        $data['activelog_tables'] = $this->log_model->history_tables;
        $data['payment_tables'] = $this->payment_model->history_tables;
        if ($data['status_id'] >= 2) {
          $this->load->model('claim_model');
          $claims = $this->plan_model->verify_policy($data['policy']);
          $data['claims'] = (!empty($claims) && ($claims['status'] == 'OK')) ? $claims['claims'] : '';
        }
      }
    }
    $data['get_activelog_history_url'] = base_url("plan/get_activelog_history/" . $data['plan_id']);
    $data['get_payment_history_url'] = base_url("plan/get_payment_history/" . $data['plan_id']);
    $data['payhistory_url'] = base_url("plan/payhistory/" . $data['plan_id']);
    $data['sum_insured_url'] = base_url("product/insured/" . $data['product_short']);
    if (!empty($data['sum_insured'])) $data['sum_insured_url'] .= "/" . $data['sum_insured'];
    $data['deductible_amount_url'] = base_url("product/deductible/" . $data['product_short']);
    $data['deductible_amount_url_now'] = $data['deductible_amount_url'];
    if (!empty($data['deductible_amount'])) {
      $data['deductible_amount_url_now'] .= "/0" . $data['deductible_amount'];
    } else {
      $data['deductible_amount_url_now'] .= "/" . $data['deductible_amount'];
    }
    if (!empty($data['plan_id'])) {
      $data['deductible_amount_url_now'] .= "/" . $data['plan_id'];
    }
    $data['province_url'] = base_url("geo/province");
    $data['country_url'] = base_url("geo/country");
    if (!empty($data['country2'])) {
      $data['province_url'] .= "/" . $data['country2'];
      $data['country_url'] .= "/" . $data['country2'];
      if (!empty($data['province2'])) {
        $data['province_url'] .= "/" . $data['province2'];
      }
    }

    $data['user_group_id'] = $beuser['user_group_id'];
    $product = $this->product_model->get_product($data['product_short']);
    $data['plan_full_name'] = $product ? $product['full_name'] : '';
    $data['status_list'] = $this->status_model->status_list();
    if ((int)$data['plan_id'] > 0) {
      $data['copy_url'] = base_url("plan/copy/" . (int)$data['plan_id']);
      $data['renewal_url'] = base_url("plan/renewal" . "/" . (int)$data['plan_id']);
      if ((int)$data['status_id'] == 1) {
        $data['pay_url'] = base_url("plan/term/" . (int)$data['plan_id']);
      } else {
        $data['pay_url'] = '';
      }
      $data['next_url'] = base_url("plan/term/" . (int)$data['plan_id']);
    } else {
      $data['copy_url'] = '';
      $data['renewal_url'] = "";
      $data['pay_url'] = '';
      $data['next_url'] = '';
    }

    $data['policy_user'] = (isset($plan) && !empty($plan['user_id'])) ? $this->user_model->get_user_by_id($plan['user_id']) : $this->user_model->get_user_by_id($beuser['user_id']);
    $data['premium_url'] = base_url("product/getpremium");
    $data['action_url'] = base_url("plan/form");
    $data['claimurl'] = base_url("claim/add") . "/";
    $data['sendpackage_url'] = base_url("plan/sendpackage") . "/";
    $data['terminate_url'] = base_url("plan/terminate") . "/";
    $data['cancel_url'] = base_url("plan/cancel") . "/";
    $data['refund_url'] = base_url("plan/refund") . "/";
    $data['revert_url'] = base_url("payment/revert") . "/";
    $data['makepay_url'] = base_url("payment/makepay");

    $data['print_card_url'] = '';
    $data['print_receipt_url'] = '';
    $data['cancel_letter_url'] = '';
    $data['refund_letter_url'] = '';
    $data['pdf_url'] = base_url('plan/pdf/' . (empty($plan['plan_id']) ? '' : $plan['plan_id']));
    $data['export_logo_url'] = base_url('plan/exportlogo') . "/";
    $data['export_price_url'] = base_url('plan/exportprice') . "/";
    $data['export_logo_price_option'] = FALSE;
    if (($beuser['user_group_id'] < 100) || ($beuser['user_id'] == 3744)) $data['export_logo_price_option'] = TRUE;
    $this->session->set_userdata('withlogo', 1);
    if (($beuser['user_group_id'] != 103) && ($beuser['user_group_id'] != 106)) {
      $this->session->set_userdata('withprice', 1);
    } else {
      $this->session->set_userdata('withprice', 0);
    }

    if (!empty($plan) && !empty($plan['status_id']) && !empty($plan['plan_id']) && ($plan['status_id'] >= 2)) {
      if ($plan['status_id'] == 5) {
        // Cancel
        if (($plan['product_short'] != 'JUS') && ($plan['product_short'] != 'NUS')) {
          $data['cancel_letter_url'] = base_url('plan/cancelprint/' . $plan['plan_id']);
        }
      } else if ($plan['status_id'] == 6) {
        // Refund
        if (($plan['product_short'] != 'JUS') && ($plan['product_short'] != 'NUS')) {
          $data['refund_letter_url'] = base_url('plan/refundprint/' . $plan['plan_id']);
        }
      } else {
        $data['print_card_url'] = base_url('plan/card/' . $plan['plan_id']);
        $data['print_receipt_url'] = base_url('plan/receipt/' . $plan['plan_id']);
      }
      if ($plan["monthlypay"] == 1) {
        $data['monthly_payment'] = $this->monthly_payment_model->get_by_plan_id($plan["plan_id"]);
        if ($monthlypay_data = $this->monthly_payment_model->get_monthlypay_data($plan["plan_id"])) {
          $data['monthly_status'] = $this->monthly_payment_model->get_monthly_status($plan, $monthlypay_data);
          $data['monthly_paid'] = $monthlypay_data["paid_premium"];
          $data['monthly_unpay'] = $monthlypay_data["premium"] - $monthlypay_data["paid_premium"];
          $data['monthly_unpay_count'] = round($data['monthly_unpay'] / $monthlypay_data["monthly_pay"]);
          $data['monthly_data'] = $monthlypay_data;
        }
      }
    }

    $data['title_txt'] = 'Policy';
    if ($vsuser = $this->session->userdata('vsuser')) {
      $this->load->model('myhome_model');
      $myhome = $this->myhome_model->get_myhome($vsuser['user_id']);
      if (!empty($myhome['logo'])) {
        $data['myhomelogo'] = base_url('agent/img') . '/' . $myhome['logo'];
      }

      if (!empty($myhome['qr'])) {
        $data['myqr'] = base_url('agent/img') . '/' . $myhome['qr'];
      }

      $data['top_menu'] = '';
      $data['menu'] = '';
    } else {
      $data['top_menu'] = $this->menu_model->load_top_menu();
      $data['menu'] = $this->menu_model->load_meun();
    }
    $data['csrf'] = array(
      'name' => $this->security->get_csrf_token_name(),
      'value' => $this->security->get_csrf_hash()
    );

    $data['do_user_id'] = 0;
    if (!in_array($data['product_short'], array("JES","JESP","JFE","JFGD","JFP","JFPL","BHS","TCS"))) {
      $douser = $this->session->userdata('user');
      if ($douser) {
        $data['do_user_id'] = $douser['user_id'];
      }
    }
    if (isset($data['error_claim'])) {
      $data['next_url'] = '';
    }

    $data['isprocessplan'] = 1;
    $data['plan_cancel_date'] = '';
    $data['plan_refund_date'] = '';
    if (!empty($plan) && !empty($plan['status_id'])) {
      $this->load->model('payment_model');
      if ($plan['status_id'] == Plan_model::CANCEL) {
        $data['plan_cancel_date'] = $this->payment_model->get_cancel_date($plan['plan_id']);
      }
      if ($plan['status_id'] == Plan_model::REFUND) {
        $data['plan_refund_date'] = $plan['refund_date'];
      }
    }
    $this->load->model('html_model');
    $data['html_model'] = $this->html_model;
    if (($data['product_short'] == 'TOP') || ($data['product_short'] == 'TOPN')) {
      $data['toppackagename'] = $this->toppackagename;
      if ($data['product_short'] == 'TOPN') {
        $data['toppackagename'] = $this->topnpackagename;
      }
      $data['premium_url'] = base_url("plan/gettoppremium");
      $data['no_change'] = 0;
      if (!empty($plan) && !empty($plan['status_id']) && !empty($plan['plan_id']) && ($plan['status_id'] >= 2) && ($data['user_group_id'] > 100)) {
        $data['no_change'] = 1;
      }

      if (!empty($plan) && !empty($plan['status_id']) && ($plan['status_id'] == Plan_model::REFUND)) {
        $data['popRefund'] = $this->load->view('plan/refund_addr', $data, TRUE);
      }
      $this->load->common('plan/top/form', $data);
    } else {
      if (!empty($plan) && !empty($plan['status_id']) && ($plan['status_id'] > 1) && ($beuser['user_group_id'] > 100)) {
        if ($data['product_short'] == 'OPL') {
          $data['insurable_options'] = $this->load->view('plan/form_opl_agent', $data, TRUE);
        } else if (($data['product_short'] == 'JFVTC') || ($data['product_short'] == 'JFR')) {
          $data['insurable_options'] = $this->load->view('plan/form_opl_agent', $data, TRUE);
        } else if ($data['product_short'] == 'JUS') {
          $data['insurable_options'] = $this->load->view('plan/form_jus_agent', $data, TRUE);
        } else if ($data['product_short'] == 'NUS') {
          $data['insurable_options'] = $this->load->view('plan/form_jus_agent', $data, TRUE);
        } else if (($data['product_short'] == 'JES') || ($data['product_short'] == 'JFPL') || ($data['product_short'] == 'JFSL') || ($data['product_short'] == 'JFGD') || ($data['product_short'] == 'TCS') || ($data['product_short'] == 'JFOS') || ($data['product_short'] == 'JESP') || ($data['product_short'] == 'JFE') || ($data['product_short'] == 'JFS') || ($data['product_short'] == 'BHS')) {
          $data['insurable_options'] = $this->load->view('plan/form_jes_agent', $data, TRUE);
        } else if (($data['product_short'] == 'JFC') || ($data['product_short'] == 'JFP')) {
          $data['insurable_options'] = $this->load->view('plan/form_jfc_agent', $data, TRUE);
        } else {
          $data['insurable_options'] = $this->load->view('plan/form_other_agent', $data, TRUE);
          $data['isprocessplan'] = 0;
        }

        $this->load->common('plan/form_agent', $data);
      } else {
        if ($data['product_short'] == 'OPL') {
          $data['insurable_options'] = $this->load->view('plan/form_opl', $data, TRUE);
        } else if (($data['product_short'] == 'JFVTC') || ($data['product_short'] == 'JFR')) {
          $data['insurable_options'] = $this->load->view('plan/form_opl', $data, TRUE);
        } else if ($data['product_short'] == 'JUS') {
          $data['insurable_options'] = $this->load->view('plan/form_jus', $data, TRUE);
        } else if ($data['product_short'] == 'NUS') {
          $data['insurable_options'] = $this->load->view('plan/form_jus', $data, TRUE);
        } else if (($data['product_short'] == 'JES') || ($data['product_short'] == 'JFPL') || ($data['product_short'] == 'JFSL') || ($data['product_short'] == 'JFGD') || ($data['product_short'] == 'TCS') || ($data['product_short'] == 'JFOS') || ($data['product_short'] == 'JESP') || ($data['product_short'] == 'JFE') || ($data['product_short'] == 'JFS') || ($data['product_short'] == 'BHS')) {
          $data['insurable_options'] = $this->load->view('plan/form_jes', $data, TRUE);
        } else if (($data['product_short'] == 'JFC') || ($data['product_short'] == 'JFP')) {
          $data['insurable_options'] = $this->load->view('plan/form_jfc', $data, TRUE);
        } else {
          $data['insurable_options'] = $this->load->view('plan/form_other', $data, TRUE);
          $data['isprocessplan'] = 0;
        }

        $data['popRefund'] = $this->load->view('plan/refund_addr', $data, TRUE);

        //$this->load->common('plan/form', $data);
        $this->load->common('plan/form', $data);
      }
    }
  }

  function get_ali_url($plan_id)
  {
    $this->load->model('user_model');
    $this->load->model('payment_model');
    $this->load->model('plan_model');
    $this->load->model('snappay_model');

    $plan = $this->plan_model->get_plan_by_id($plan_id);
    $sekey = $this->input->get('sekey');
    if (!$plan) {
      show_error("Error 1");
    }
    $beuser = $this->user_model->get_user_by_id($plan['user_id']);
    $key = $this->plan_model->get_plan_key($plan_id);
    if ($key != $sekey) {
      show_error("Error 2");
    }
    $lateTm1 = strtotime($plan['last_update']) + 48 * 3600;
    $lateTm2 = strtotime($plan['effective_date']) + 23 * 3600 + 1800; // 23:30
    if ($lateTm1 > $lateTm2) {
      $lateTm1 = $lateTm2;
    }
    if ($plan['status_id'] != Plan_model::CHANGED) {
      if (time() > $lateTm1) {
        show_error("This pay link is expired. Please contact your agent to Pay");
      }
    }
    $payment_total = $plan['premium'] - $this->payment_model->get_total_paid($plan['plan_id'], 'premium', $plan['apply_date']);
    if ($payment_total <= 0) {
      show_error("Do not need pay");
    }
    $pay_url = $this->snappay_model->get_pay_url($plan, $payment_total, $sekey);
    die($pay_url);
  }

  function get_activelog_history($plan_id)
  {
    $beuser = $this->func_model->verify_login();
    $this->load->model('log_model');
    $tb = $this->input->get('tb');
    $activelog_tables = $this->log_model->history_tables;

    $rt = "";
    if (in_array($tb, $activelog_tables)) {
      $records = $this->log_model->get_activity_by_plan_id_tb($plan_id, $tb);
      foreach ($records as $p) {
        $rt .= "<tr>\n";
        $rt .= "<td>" . htmlspecialchars($p['username']) . "</td>\n";
        $rt .= "<td>" . $p['tm'] . "</td>\n";
        $rt .= "<td>" . htmlspecialchars($p['message']) . "</td>\n";
        $rt .= "</tr>\n";
      }
    }
    die($rt);
  }

  function get_payment_history($plan_id)
  {
    $beuser = $this->func_model->verify_login();
    $this->load->model('payment_model');
    $this->load->model('plan_model');
    $this->load->model('monthly_payment_model');

    $tb = $this->input->get('tb');
    $payment_tables = $this->payment_model->history_tables;
    $rt = "";
    $plan = $this->plan_model->get_plan_by_id($plan_id);
    if (empty($plan)) {
      return $rt;
    }

    if (in_array($tb, $payment_tables)) {
      $payments = $this->payment_model->get_payment_by_plan_id_tb($plan_id, $tb);
      foreach ($payments as $p) {
        $pay_str = '';
        if ($p['pay_type'] == 'up_commission') continue;
        if ($p['pay_type'] == 'refund_up_commission') continue;
        if ($p['pay_type'] == 'cancel_up_commission') continue;

        $sbstr = substr($p['pay_type'], 0, 6);
        if ($p['ispaid']) {
          $pay_str = 'Paid';
        } else {
          if ($sbstr == 'refund') {
            $pay_str = "<a href='" . base_url("payment/revert") . "/" . $p['payment_id'] . "'>Revert Refund</a>";
          } else if ($sbstr == 'cancel') {
            $pay_str = "<a href='" . base_url("payment/revert") . "/" . $p['payment_id'] . "'>Revert Cancel</a>";
          } else {
            $pay_str = '-';
          }
        }
        $pay_info = '';
        $ck_info = $p['cheque_number'];
        if ($p['pay_date'] > "2020-01-01") $ck_info .= ":" . $p['pay_date'];
        if (!empty($p['invoice_num'])) $pay_info .= "[" . $p['invoice_num'] . "]";
        if (!empty($p['bank_name'])) $pay_info .= "[" . $p['bank_name'] . "]";
        if (!empty($p['payor_name'])) $pay_info .= "[" . $p['payor_name'] . "]";
        if (!empty($p['cheque_number'])) $pay_info .= "[" . $p['cheque_number'] . "]";
        if (!empty($p['pay_to'])) $pay_info .= "[" . $p['pay_to'] . "]";
        if (!empty($p['name'])) $pay_info .= "[" . $p['name'] . "]";
        if (!empty($p['first5'])) $pay_info .= "[" . $p['first5'] . "]";
        if (!empty($p['last4'])) $pay_info .= "[" . $p['last4'] . "]";
        if (!empty($p['expiry_month'])) $pay_info .= "[" . $p['expiry_month'] . "]";
        if (!empty($p['expiry_year'])) $pay_info .= "[" . $p['expiry_year'] . "]";

        $pay_type = $p['pay_type'];
        if ($plan["monthlypay"] && ($mp = $this->monthly_payment_model->get_by_payment_id($plan_id, $p["payment_id"]))) {
          if ($mp["pay_type"]) {
            $pay_type = "Recurring Premium";
          } else {
            $pay_type = "Initial Premium";
          }
        }

        $rt .= "<tr>\n";
        $rt .= "<td>" . (empty($p['ispaid']) ? "<input type='checkbox' name='payment[]' value='" . $p['payment_id'] . "'>" : "") . "</td>\n";
        $rt .= "<td>" . $p['last_update'] . "</td>\n";
        $rt .= "<td>" . $pay_type . "</td>\n";
        $rt .= "<td>" . $p['pay_mothed'] . "</td>\n";
				$rt .= "<td>" . number_format($p['amount'], 2) . "</td>\n";
        if (($plan["policy"] != "TOP") && ($plan["policy"] != "TOPN")) {
          $rt .= "<td>" . number_format($p['admin_fee'], 2) . "</td>\n";
        }
        $rt .= "<td>" . $p['rate'] . "%</td>\n";
        $rt .= "<td>" . $pay_str . "</td>\n";
        $rt .= "<td>" . $ck_info . "</td>\n";
        $rt .= "<td>" . $pay_info . "</td>\n";
        $rt .= "<td>" . ((strlen($p['note']) > 60) ? (htmlspecialchars(substr($p['note'], 0, 57)) . "...") : htmlspecialchars($p['note'])) . "</td>\n";
        $rt .= "</tr>\n";
      }
    }
    die($rt);
  }

  function gettoppremium()
  {
    $beuser = $this->func_model->verify_login(TRUE, TRUE);
    $this->load->model('product_model');
    $data = array('status' => 'Fail', 'message' => '');
    // Remove Top from Sep 1, Add back 2022-04-14
    if ($this->input->post()) {
      $data = $this->product_model->get_top_premium($this->input->post());
      /*
			if ($this->form_valid()) {
				$data = $this->product_model->get_top_premium($this->input->post());
			} else {
				$data['message'] = "Please fill in required data"; 
				$data['error'] = $this->error;
			}
			*/
    }

    header('Content-Type: application/json');
    echo json_encode($data);
  }

  function payhistory($plan_id)
  {
    $beuser = $this->func_model->verify_login();

    $this->load->model('plan_model');
    $this->load->model('payment_model');
    $data['show_history'] = 1;
    $sort = $this->input->get('s');
    $data['payments'] = $this->payment_model->get_payment_by_plan_id($plan_id, $sort);
    $data['total_payment'] = array();
    if ($sort == 'type') {
      foreach ($data['payments'] as $pay) {
        if (isset($data['total_payment'][$pay['pay_type']])) {
          $data['total_payment'][$pay['pay_type']] += $pay['amount'];
        } else {
          $data['total_payment'][$pay['pay_type']] = $pay['amount'];
        }
      }
    }

    $data['payhistory_url'] = base_url("plan/payhistory/" . $plan_id);
    $data['user_group_id'] = $beuser['user_group_id'];
    $data['revert_url'] = base_url("payment/revert") . "/";
    $data['makepay_url'] = base_url("payment/makepay");
    $this->load->model('html_model');
    $data['html_model'] = $this->html_model;

    $data['csrf'] = array(
      'name' => $this->security->get_csrf_token_name(),
      'value' => $this->security->get_csrf_hash()
    );

    $this->load->view('plan/form_payment', $data);
  }

  function add()
  {
    $beuser = $this->func_model->verify_login(TRUE, TRUE);
    $product_short = $this->input->post_get('product_short');
    if (empty($product_short)) {
      redirect(base_url('production'));
    }
    $plan = array('product_short' => $product_short);
    return ($this->form($plan));
  }

  function term($plan_id = 0)
  {
    $beuser = $this->func_model->verify_login(TRUE, TRUE);
    $this->load->model('plan_model');
    if (empty($plan_id)) {
      $plan_id = $this->input->post('plan_id');
    }
    if (empty($plan_id)) {
      redirect(base_url('production'));
    }
    $plan = $this->plan_model->get_plan_by_id($plan_id);
    if (empty($plan)) {
      redirect(base_url('production'));
    }

    $data['message'] = '';
    if ($this->input->post('submit')) {
      $agree = $this->input->post('agree');
      if ($agree) {
        if (empty($plan['agree'])) {
          $this->load->model('product_model');

          $para = array('agree' => 1);
          $this->plan_model->update($plan_id, $para);
          $plan = $this->plan_model->get_plan_by_id($plan_id);
          $para = array(
            'plan_id' => $plan_id,
            'customer_id' => $plan['customer_id'],
            'payment_id' => 0,
            'message' => $this->plan_model->logstr,
            'systemlog' => $this->plan_model->sqlstr
          );
          $this->log_model->activity('plan', $para);
        }

        redirect('plan/detail/' . $plan_id);
      } else {
        $data['message'] = 'You need agree term and conditions to continue.';
      }
    }
    $data['plan_id'] = $plan_id;
    $data['agree'] = $plan['agree'];

    $data['action_url'] = base_url('plan/term');
    $data['title_txt'] = 'Policy';
    if ($vsuser = $this->session->userdata('vsuser')) {
      $this->load->model('myhome_model');
      $myhome = $this->myhome_model->get_myhome($vsuser['user_id']);
      if (!empty($myhome['logo'])) {
        $data['myhomelogo'] = base_url('agent/img') . '/' . $myhome['logo'];
      }

      if (!empty($myhome['qr'])) {
        $data['myqr'] = base_url('agent/img') . '/' . $myhome['qr'];
      }

      $data['top_menu'] = '';
      $data['menu'] = '';
    } else {
      $data['top_menu'] = $this->menu_model->load_top_menu();
      $data['menu'] = $this->menu_model->load_meun();
    }
    $data['csrf'] = array(
      'name' => $this->security->get_csrf_token_name(),
      'value' => $this->security->get_csrf_hash()
    );
    $this->load->model('html_model');
    $data['html_model'] = $this->html_model;

    $this->load->common('plan/term', $data);
  }

  private function credit_card_negative()
  {
    $this->load->model('plan_model');
    $this->load->model('plan_history_model');
    $this->load->model('product_model');
    $this->load->model('payment_model');

    $plan_id = $this->input->post('plan_id');
    // $premium = preg_replace("/[^0-9\.-]/", "", $this->input->post('premium'));
    $premium = (float)$this->input->post('premium');

    $plan = $this->plan_model->get_plan_by_id($plan_id);
    $product = $this->product_model->get_product($plan['product_short']);
    $dt = array();
    $dt['plan_id'] = $plan_id;
    $dt['currency'] = $product['currency'];
    $dt['pay_mothed'] = 'Credit Card';
    $dt['name'] = 'No Card Needs';
    $dt['added'] = date('c');
    $dt['first5'] = 'XXXXX';
    $dt['last4'] = 'XXXX';
    $dt['expiry_month'] = '01';
    $dt['expiry_year'] = '01';
    $dt['ispaid'] = 0;
    $commission_rate = $this->product_model->get_commission_rate($plan['product_short'], $plan['user_id']);
    if ((($plan['product_short'] == 'TOP') || ($plan['product_short'] == 'TOPN')) && ($plan['totalyears'] > 60)) {
      if ($commission_rate > 15) {
        $commission_rate -= 15;
      } else {
        $commission_rate = 0;
      }
    }
    if ($plan['product_short'] == 'TOP') {
      $commission_amount = ($premium - ($plan['tax'] * $premium / $plan['premium'])) * $commission_rate / 100.0;
    } else {
      $commission_amount = $premium * $commission_rate / 100.0;
    }
    $up_commission_rate = $this->product_model->get_up_commission_rate($plan['product_short']);
    $up_commission_amount = $premium * $up_commission_rate / 100.0;

    $dt['amount'] = $premium;
    $dt['rate'] = 100;
    $dt['pay_type'] = 'premium';
    $dt['premium_payment_id'] = 0;
    $payment_id = $this->payment_model->add($dt);
    $para = array(
      'plan_id' => $plan_id,
      'customer_id' => $plan['customer_id'],
      'payment_id' => $payment_id,
      'message' => $this->payment_model->logstr,
      'systemlog' => $this->payment_model->sqlstr
    );
    $this->log_model->activity('payment', $para);

    // upstream commission
    $dt['amount'] = $up_commission_amount;
    $dt['rate'] = $up_commission_rate;
    $dt['pay_type'] = 'up_commission';
    $dt['premium_payment_id'] = $payment_id;
    $up_commission_payment_id = $this->payment_model->add($dt);
    $para = array(
      'plan_id' => $plan_id,
      'customer_id' => $plan['customer_id'],
      'payment_id' => $up_commission_payment_id,
      'message' => $this->payment_model->logstr,
      'systemlog' => $this->payment_model->sqlstr
    );
    $this->log_model->activity('up_commission', $para);

    // commission
    $dt['amount'] = $commission_amount;
    $dt['rate'] = $commission_rate;
    $dt['pay_type'] = 'commission';
    $dt['premium_payment_id'] = $payment_id;
    if (($plan['product_short'] == 'OPL') || ($plan['product_short'] == 'JFVTC') || ($plan['product_short'] == 'JFR')) {
      $nowtm = time();
      $efftm = strtotime($plan['effective_date']);
      if ($nowtm <= $efftm) {
        if (($plan['sum_insured'] >= 100000) && ($plan['totaldays'] >= 365)) {
          if ($this->payment_model->adjust_commission_added_date($plan_id, $plan['effective_date'])) {
            $para = array(
              'plan_id' => $plan_id,
              'customer_id' => $plan['customer_id'],
              'payment_id' => 0,
              'message' => 'adjust apply time to effective date : ' . $plan_id . ' [ ' . $plan['effective_date'] . ' ]',
              'systemlog' => $this->payment_model->sqlstr
            );
            $this->log_model->activity('commission', $para);
          }
          $dt['added'] = $plan['effective_date'];
          /* cause bug	
				} else {
					if ($this->payment_model->adjust_commission_added_back_date($plan_id, date('Y-m-d'))) {
						$para = array(
								'plan_id' => $plan_id,
								'customer_id' => $plan['customer_id'],
								'payment_id' => 0,
								'message' => 'adjust apply time to today : ' . $plan_id . ' [ ' . date('Y-m-d') . ' ]',
								'systemlog' => $this->payment_model->sqlstr
						);
						$this->log_model->activity('commission', $para);
					}
				*/
        }
      }
    }
    $commission_payment_id = $this->payment_model->add($dt);
    $para = array(
      'plan_id' => $plan_id,
      'customer_id' => $plan['customer_id'],
      'payment_id' => $commission_payment_id,
      'message' => $this->payment_model->logstr,
      'systemlog' => $this->payment_model->sqlstr
    );
    $this->log_model->activity('commission', $para);

    $history_id = 0;
    if (($history = $this->plan_history_model->get_plan_history_by_plan_id($plan_id)) && ($history["actualrate"] > 0)) {
      $history_id = $history["plan_history_id"];
    } else {
      // Add missing first record.
      if ($plan['status_id'] > 1) {
        $history_id = $this->plan_history_model->add($plan_id, $plan['status_id']);
      }
    }

    $payinfo = "Credit Card: paymount is negative";
    $para = array('payment_id' => $payment_id, 'payinfo' => $payinfo, 'commission_payment_id' => $commission_payment_id, 'status_id' => Plan_model::SOLD, 'policy' => $this->plan_model->get_policy_number($plan_id, 2));
    $this->plan_model->update($plan_id, $para);
    if ($history_id) {
      $this->plan_history_model->add_remove($history_id);
    }
    $this->plan_history_model->add($plan_id, Plan_model::SOLD);

    $para = array(
      'plan_id' => $plan_id,
      'customer_id' => $plan['customer_id'],
      'payment_id' => $payment_id,
      'message' => $this->plan_model->logstr,
      'systemlog' => $this->plan_model->sqlstr
    );
    $this->log_model->activity('plan', $para);
  }

  private function credit_card()
  {
    $this->load->model('plan_model');
    $this->load->model('plan_history_model');
    $this->load->model('product_model');
    $this->load->model('payment_model');
    $this->load->model('monthly_payment_model');

    $plan_id = $this->input->post('plan_id');
    // $premium = preg_replace("/[^0-9\.-]/", "", $this->input->post('premium'));
    $premium = (float)$this->input->post('premium');
    if ($premium < 0) {
      return $this->credit_card_negative();
    }
    $plan = $this->plan_model->get_plan_by_id($plan_id);

    $monthlypay = $this->input->post('monthlypay');
    $first_pay = $this->input->post('first_pay');
    $month_pay = $this->input->post('month_pay');
    if ((strtolower($monthlypay) == "on") || ($monthlypay == 1)) {
      $monthlypay = 1;
    } else {
      $monthlypay = 0;
    }

    if ($monthlypay && (($plan['status_id'] != Plan_model::QUOTE) || empty($first_pay) || empty($month_pay) || ($first_pay < ($month_pay * 2)))) {
      $this->error = 'Monthly Pay has problem, Please contact Staff.';
    } else if ($monthlypay && empty($this->input->post('card_email_address'))) {
      $this->error = 'Please input Card Email Address.';
    } else if ($monthlypay && empty($this->input->post('card_phone_number'))) {
      $this->error = 'Please input Card Phone Number.';
    } else if ($monthlypay && empty($this->input->post('card_address_line1'))) {
      $this->error = 'Please input Card Address.';
    } else if ($monthlypay && empty($this->input->post('card_city'))) {
      $this->error = 'Please input Card City.';
    } else if ($monthlypay && empty($this->input->post('card_province'))) {
      $this->error = 'Please input Card Province.';
    } else if ($monthlypay && empty($this->input->post('card_postal_code'))) {
      $this->error = 'Please input Card Postal Code.';
    } else if ($monthlypay && empty($this->input->post('card_country'))) {
      $this->error = 'Please input Card Country.';
    } else if (empty($this->input->post('card_number'))) {
      $this->error = 'Please input Card Number.';
    } else if (empty($this->input->post('card_name'))) {
      $this->error = 'Please input Card Name.';
    } else if (empty($this->input->post('expiry_month'))) {
      $this->error = 'Please select Expiry Month.';
    } else if (empty($this->input->post('expiry_year'))) {
      $this->error = 'Please select Expiry Year.';
    } else if (empty($this->input->post('card_cvv'))) {
      $this->error = 'Please Input Card CVV';
    } else {
      $card_number = $this->input->post('card_number');
      $card_name = $this->input->post('card_name');
      $expiry_month = $this->input->post('expiry_month');
      $expiry_year = $this->input->post('expiry_year');
      $card_cvv = $this->input->post('card_cvv');

      $card_number = preg_replace('#[^0-9]#', '', $card_number);
      $card_cvv = preg_replace('#[^0-9]#', '', $card_cvv);
      $card_number_len = strlen($card_number);
      $card_cvv_len = strlen($card_cvv);

      if (($card_number_len < 13) || ($card_number_len > 16)) {
        $this->error = 'Invalid Card Number';
      } else if (($card_cvv_len < 3) || ($card_cvv_len > 4)) {
        $this->error = 'Invalid Card Number CVV';
      } else {
        $product = $this->product_model->get_product($plan['product_short']);
        $monthly_payment_id = 0;
        // if ($monthlypay == 1) {
        // 	$currentDate = new DateTime($plan['effective_date']);
        // 	$this->monthly_payment_model->clear_old($plan_id);
        // 	if ($monthly_payment_id = $this->monthly_payment_model->add(['plan_id'=>$plan_id, 'amount' => $first_pay, 'pay_type' => 0, 'pay_date' => date("Y-m-d")])) {
        // 		$premium = $first_pay;
        // 		for ($i = 0; $i < 10; $i++) {
        // 			$this->monthly_payment_model->add(['plan_id'=>$plan_id, 'amount' => $month_pay, 'pay_date' => $currentDate->format("Y-m-d")]);
        // 			$currentDate->modify('+1 month');
        // 		}
        // 	}
        // }
        $dt = array();
        $dt['plan_id'] = $plan_id;
        $dt['currency'] = $product['currency'];
        $dt['pay_mothed'] = 'Credit Card';
        $dt['name'] = $card_name;
        $dt['added'] = date('c');
        $dt['first5'] = substr($card_number, 0, 5);
        $dt['last4'] = substr($card_number, -4);
        $dt['expiry_month'] = $expiry_month;
        $dt['expiry_year'] = $expiry_year;
        $dt['ispaid'] = 0;
        $commission_rate = $this->product_model->get_commission_rate($plan['product_short'], $plan['user_id']);
        if ((($plan['product_short'] == 'TOP') || ($plan['product_short'] == 'TOPN')) && ($plan['totalyears'] > 60)) {
          if ($commission_rate > 15) {
            $commission_rate -= 15;
          } else {
            $commission_rate = 0;
          }
        }
        if ($plan['product_short'] == 'TOP') {
          $commission_amount = ($premium - ($plan['tax'] * $premium / $plan['premium'])) * $commission_rate / 100.0;
        } else {
          $commission_amount = $premium * $commission_rate / 100.0;
        }
        $up_commission_rate = $this->product_model->get_up_commission_rate($plan['product_short']);
        $up_commission_amount = $premium * $up_commission_rate / 100.0;

        $dt['amount'] = $premium;
        $dt['rate'] = 100;
        $dt['pay_type'] = 'premium';
        $dt['premium_payment_id'] = 0;
        $payment_id = $this->payment_model->add($dt);
        $para = array(
          'plan_id' => $plan_id,
          'customer_id' => $plan['customer_id'],
          'payment_id' => $payment_id,
          'message' => $this->payment_model->logstr,
          'systemlog' => $this->payment_model->sqlstr
        );
        $this->log_model->activity('payment', $para);

        // upstream commission
        $dt['amount'] = $up_commission_amount;
        $dt['rate'] = $up_commission_rate;
        $dt['pay_type'] = 'up_commission';
        $dt['premium_payment_id'] = $payment_id;
        $up_commission_payment_id = $this->payment_model->add($dt);
        $para = array(
          'plan_id' => $plan_id,
          'customer_id' => $plan['customer_id'],
          'payment_id' => $up_commission_payment_id,
          'message' => $this->payment_model->logstr,
          'systemlog' => $this->payment_model->sqlstr
        );
        $this->log_model->activity('up_commission', $para);

        // commission
        $dt['amount'] = $commission_amount;
        $dt['rate'] = $commission_rate;
        $dt['pay_type'] = 'commission';
        $dt['premium_payment_id'] = $payment_id;
        if (($plan['product_short'] == 'OPL') || ($plan['product_short'] == 'JFVTC') || ($plan['product_short'] == 'JFR')) {
          $nowtm = time();
          $efftm = strtotime($plan['effective_date']);
          if ($nowtm <= $efftm) {
            if (($plan['sum_insured'] >= 100000) && ($plan['totaldays'] >= 365)) {
              if ($this->payment_model->adjust_commission_added_date($plan_id, $plan['effective_date'])) {
                $para = array(
                  'plan_id' => $plan_id,
                  'customer_id' => $plan['customer_id'],
                  'payment_id' => 0,
                  'message' => 'adjust apply time to effective date : ' . $plan_id . ' [ ' . $plan['effective_date'] . ' ]',
                  'systemlog' => $this->payment_model->sqlstr
                );
                $this->log_model->activity('commission', $para);
              }
              $dt['added'] = $plan['effective_date'];
            } else {
              if ($this->payment_model->adjust_commission_added_back_date($plan_id, date('Y-m-d'))) {
                $para = array(
                  'plan_id' => $plan_id,
                  'customer_id' => $plan['customer_id'],
                  'payment_id' => 0,
                  'message' => 'adjust apply time to today : ' . $plan_id . ' [ ' . date('Y-m-d') . ' ]',
                  'systemlog' => $this->payment_model->sqlstr
                );
                $this->log_model->activity('commission', $para);
              }
            }
          }
        }
        $commission_payment_id = $this->payment_model->add($dt);
        $para = array(
          'plan_id' => $plan_id,
          'customer_id' => $plan['customer_id'],
          'payment_id' => $commission_payment_id,
          'message' => $this->payment_model->logstr,
          'systemlog' => $this->payment_model->sqlstr
        );
        $this->log_model->activity('commission', $para);
        $beanstream = new \Beanstream\Gateway($product['merchent_id'], $product['apikey'], 'www', 'v1');
        $payment_data = array(
          'order_number' => $plan_id,
          'amount' => $premium,
          'payment_method' => 'card',
          'customer_ip' => $this->input->ip_address(),
          'customer_ip' => $this->input->ip_address(),
          'card' => array(
            'name' => $card_name,
            'number' => $card_number,
            'expiry_month' => $expiry_month,
            'expiry_year' => $expiry_year,
            'cvd' => $card_cvv
          )
        );
        try {
          $result = $beanstream->payments()->makeCardPayment($payment_data, TRUE); // set to FALSE for Pre-Auth
          if (isset($result['approved'])) {
            $history_id = 0;
            if (($history = $this->plan_history_model->get_plan_history_by_plan_id($plan_id)) && ($history["actualrate"] > 0)) {
              $history_id = $history["plan_history_id"];
            } else {
              // Add missing first record.
              if ($plan['status_id'] > 1) {
                $history_id = $this->plan_history_model->add($plan_id, $plan['status_id']);
              }
            }

            $payinfo = "Credit Card: " . substr($card_number, 0, 5) . "xxx" . substr($card_number, -4) . " " . $card_name .  " " . $expiry_month . "/" . $expiry_year;

            $para = array('payment_id' => $payment_id, 'payinfo' => $payinfo, 'commission_payment_id' => $commission_payment_id, 'status_id' => Plan_model::PAID, 'policy' => $this->plan_model->get_policy_number($plan_id, 2), "monthlypay" => $monthlypay);
            $this->plan_model->update($plan_id, $para);
            $para = array(
              'plan_id' => $plan_id,
              'customer_id' => $plan['customer_id'],
              'payment_id' => $payment_id,
              'message' => $this->plan_model->logstr,
              'systemlog' => $this->plan_model->sqlstr
            );
            $this->log_model->activity('plan', $para);
            if ($history_id) {
              $this->plan_history_model->add_remove($history_id);
            }
            $this->plan_history_model->add($plan_id, Plan_model::PAID);

            $dt = array();
            $dt['ispaid'] = 1;
            $dt['note'] = "Success: Raw Data=> " . json_encode($result);
            $payment_id = $this->payment_model->update($payment_id, $dt);
            $para = array(
              'plan_id' => $plan_id,
              'customer_id' => $plan['customer_id'],
              'payment_id' => $payment_id,
              'message' => $this->payment_model->logstr,
              'systemlog' => $this->payment_model->sqlstr
            );
            $this->log_model->activity('payment', $para);
            // If in Quebec, send French version package
            $sendfrench = 0;
            if (($plan["province2"] == "QC") && in_array($plan["product_short"], $this->french_plan)) {
              $sendfrench = 1;
            }
            if (in_array($plan["product_short"], $this->with_price_plan)) {
              $this->sendpackage($plan_id, $sendfrench, array('withlogo' => 1, 'withprice' => 1));
            } else if (in_array($plan["product_short"], $this->without_price_plan)) {
              $this->sendpackage($plan_id, $sendfrench, array('withlogo' => 1, 'withprice' => 0));
            } else if ($sendfrench) {
              $this->sendpackage($plan_id, $sendfrench);
            }
          } else {
            $payinfo = "Credit Card: " . substr($card_number, 0, 5) . "xxx" . substr($card_number, -4) . " " . $card_name .  " " . $expiry_month . "/" . $expiry_year;

            $para = array('payment_id' => $payment_id, 'payinfo' => $payinfo, 'commission_payment_id' => $commission_payment_id);
            $this->plan_model->update($plan_id, $para);
            $para = array(
              'plan_id' => $plan_id,
              'customer_id' => $plan['customer_id'],
              'payment_id' => $payment_id,
              'message' => $this->plan_model->logstr,
              'systemlog' => $this->plan_model->sqlstr
            );
            $this->log_model->activity('plan', $para);

            $dt = array();
            $dt['ispaid'] = 0;
            $dt['amount'] = 0;
            $dt['note'] = "Failur pay (" . $premium . "): Raw Data=> " . json_encode($result);
            $payment_id = $this->payment_model->update($payment_id, $dt);
            $para = array(
              'plan_id' => $plan_id,
              'customer_id' => $plan['customer_id'],
              'payment_id' => $payment_id,
              'message' => $this->payment_model->logstr,
              'systemlog' => $this->payment_model->sqlstr
            );
            $this->log_model->activity('payment', $para);
            $commission_payment_id = $this->payment_model->update($commission_payment_id, $dt);
            $up_commission_payment_id = $this->payment_model->update($up_commission_payment_id, $dt);
            $this->error = 'Card payment failed. Incorrect card information or insufficient credit.';
          }
        } catch (\Beanstream\Exception $e) {
          $payinfo = "Credit Card: " . substr($card_number, 0, 5) . "xxx" . substr($card_number, -4) . " " . $card_name .  " " . $expiry_month . "/" . $expiry_year;

          $para = array('payment_id' => $payment_id, 'payinfo' => $payinfo, 'commission_payment_id' => $commission_payment_id);
          $this->plan_model->update($plan_id, $para);
          $para = array(
            'plan_id' => $plan_id,
            'customer_id' => $plan['customer_id'],
            'payment_id' => $payment_id,
            'message' => $this->plan_model->logstr,
            'systemlog' => $this->plan_model->sqlstr
          );
          $this->log_model->activity('plan', $para);

          // print_r ( $e->getMessage() );
          $dt = array();
          $dt['ispaid'] = 0;
          $dt['amount'] = 0;
          $dt['note'] = "Failur pay (" . $premium . "): (libraray) Raw Data=> " . $e->getMessage() . " : " . json_encode($e);
          $payment_id = $this->payment_model->update($payment_id, $dt);
          $para = array(
            'plan_id' => $plan_id,
            'customer_id' => $plan['customer_id'],
            'payment_id' => $payment_id,
            'message' => $this->payment_model->logstr,
            'systemlog' => $this->payment_model->sqlstr
          );
          $this->log_model->activity('payment', $para);
          $commission_payment_id = $this->payment_model->update($commission_payment_id, $dt);
          $up_commission_payment_id = $this->payment_model->update($up_commission_payment_id, $dt);
          $this->error = 'Payment failed. Please verify your credit card info.';
        }
      } // number length check
    }
  }

  private function cash()
  {
    $this->load->model('plan_model');
    $this->load->model('plan_history_model');
    $this->load->model('product_model');
    $this->load->model('payment_model');

    $plan_id = $this->input->post('plan_id');
    $premium = preg_replace("/[^0-9\.-]/", "", $this->input->post('premium'));
    $premium = (float)$premium;
    $payinfo = "Pay Cash: " . 'Premium: $' . $premium . "; ";

    $plan = $this->plan_model->get_plan_by_id($plan_id);
    $product = $this->product_model->get_product($plan['product_short']);
    $dt = array();
    $dt['plan_id'] = $plan_id;
    $dt['amount'] = $premium;
    $dt['pay_type'] = 'premium';
    $dt['currency'] = $product['currency'];
    $dt['pay_mothed'] = 'Cash';
    $dt['added'] = date('c');
    $dt['note'] = $payinfo;
    $dt['ispaid'] = 0;

    $commission_rate = $this->product_model->get_commission_rate($plan['product_short'], $plan['user_id']);
    if ((($plan['product_short'] == 'TOP') || ($plan['product_short'] == 'TOPN')) && ($plan['totalyears'] > 60)) {
      if ($commission_rate > 15) {
        $commission_rate -= 15;
      } else {
        $commission_rate = 0;
      }
    }
    if ($plan['product_short'] == 'TOP') {
      $commission_amount = ($premium - ($plan['tax'] * $premium / $plan['premium'])) * $commission_rate / 100.0;
    } else {
      $commission_amount = $premium * $commission_rate / 100.0;
    }
    $up_commission_rate = $this->product_model->get_up_commission_rate($plan['product_short']);
    $up_commission_amount = $premium * $up_commission_rate / 100.0;

    $dt['amount'] = $premium;
    $dt['rate'] = 100;
    $dt['pay_type'] = 'premium';
    $dt['premium_payment_id'] = 0;
    $payment_id = $this->payment_model->add($dt);
    $para = array(
      'plan_id' => $plan_id,
      'customer_id' => $plan['customer_id'],
      'payment_id' => $payment_id,
      'message' => $this->payment_model->logstr,
      'systemlog' => $this->payment_model->sqlstr
    );
    $this->log_model->activity('payment', $para);

    // up commission
    $dt['amount'] = $up_commission_amount;
    $dt['rate'] = $up_commission_rate;
    $dt['pay_type'] = 'up_commission';
    $dt['premium_payment_id'] = $payment_id;
    $up_commission_payment_id = $this->payment_model->add($dt);
    $para = array(
      'plan_id' => $plan_id,
      'customer_id' => $plan['customer_id'],
      'payment_id' => $up_commission_payment_id,
      'message' => $this->payment_model->logstr,
      'systemlog' => $this->payment_model->sqlstr
    );
    $this->log_model->activity('up_commission', $para);

    // commission
    $dt['amount'] = $commission_amount;
    $dt['rate'] = $commission_rate;
    $dt['pay_type'] = 'commission';
    $dt['premium_payment_id'] = $payment_id;
    if (($plan['product_short'] == 'OPL') || ($plan['product_short'] == 'JFVTC') || ($plan['product_short'] == 'JFR')) {
      $nowtm = time();
      $efftm = strtotime($plan['effective_date']);
      if ($nowtm <= $efftm) {
        if (($plan['sum_insured'] >= 100000) && ($plan['totaldays'] >= 365)) {
          if ($this->payment_model->adjust_commission_added_date($plan_id, $plan['effective_date'])) {
            $para = array(
              'plan_id' => $plan_id,
              'customer_id' => $plan['customer_id'],
              'payment_id' => 0,
              'message' => 'adjust apply time to effective date : ' . $plan_id . ' [ ' . $plan['effective_date'] . ' ]',
              'systemlog' => $this->payment_model->sqlstr
            );
            $this->log_model->activity('commission', $para);
          }
          $dt['added'] = $plan['effective_date'];
        } else {
          if ($this->payment_model->adjust_commission_added_back_date($plan_id, date('Y-m-d'))) {
            $para = array(
              'plan_id' => $plan_id,
              'customer_id' => $plan['customer_id'],
              'payment_id' => 0,
              'message' => 'adjust apply time to today : ' . $plan_id . ' [ ' . date('Y-m-d') . ' ]',
              'systemlog' => $this->payment_model->sqlstr
            );
            $this->log_model->activity('commission', $para);
          }
        }
      }
    }
    $commission_payment_id = $this->payment_model->add($dt);
    $para = array(
      'plan_id' => $plan_id,
      'customer_id' => $plan['customer_id'],
      'payment_id' => $commission_payment_id,
      'message' => $this->payment_model->logstr,
      'systemlog' => $this->payment_model->sqlstr
    );
    $this->log_model->activity('commission', $para);

    $history_id = 0;
    if (($history = $this->plan_history_model->get_plan_history_by_plan_id($plan_id)) && ($history["actualrate"] > 0)) {
      $history_id = $history["plan_history_id"];
    } else {
      // Add missing first record.
      if ($plan['status_id'] > 1) {
        $history_id = $this->plan_history_model->add($plan_id, $plan['status_id']);
      }
    }

    $para = array('payment_id' => $payment_id, 'payinfo' => $payinfo, 'commission_payment_id' => $commission_payment_id, 'status_id' => Plan_model::SOLD, 'policy' => $this->plan_model->get_policy_number($plan_id, 2));
    $this->plan_model->update($plan_id, $para);
    if ($history_id) {
      $this->plan_history_model->add_remove($history_id);
    }
    $this->plan_history_model->add($plan_id, Plan_model::SOLD);

    $para = array(
      'plan_id' => $plan_id,
      'customer_id' => $plan['customer_id'],
      'payment_id' => $payment_id,
      'message' => $this->plan_model->logstr,
      'systemlog' => $this->plan_model->sqlstr
    );
    $this->log_model->activity('plan', $para);
    // If in Quebec, send French version package
    $sendfrench = 0;
    if (($plan["province2"] == "QC") && in_array($plan["product_short"], $this->french_plan)) {
      $sendfrench = 1;
    }
    if (in_array($plan["product_short"], $this->with_price_plan)) {
      $this->sendpackage($plan_id, $sendfrench, array('withlogo' => 1, 'withprice' => 1));
    } else if (in_array($plan["product_short"], $this->without_price_plan)) {
      $this->sendpackage($plan_id, $sendfrench, array('withlogo' => 1, 'withprice' => 0));
    } else if ($sendfrench) {
      $this->sendpackage($plan_id, $sendfrench);
    }
  }

  private function cheque()
  {
    $this->load->model('plan_model');
    $this->load->model('plan_history_model');
    $this->load->model('product_model');
    $this->load->model('payment_model');

    $plan_id = $this->input->post('plan_id');
    $premium = preg_replace("/[^0-9\.-]/", "", $this->input->post('premium'));
    $premium = (float)$premium;
    $payinfo  = 'Invoice Number: ' . $this->input->post('invoice_num') . "; ";
    $payinfo .= 'Bank Name: ' . $this->input->post('bank_name') . "; ";
    $payinfo .= 'Payor Name: ' . $this->input->post('payor_name') . "; ";
    $payinfo .= 'Cheque#: ' . $this->input->post('cheque_number') . "; ";
    $payinfo .= 'Premium: $' . $this->input->post('premium') . "; ";

    $plan = $this->plan_model->get_plan_by_id($plan_id);
    $product = $this->product_model->get_product($plan['product_short']);
    $dt = array();
    $dt['plan_id'] = $plan_id;
    $dt['amount'] = $premium;
    $dt['pay_type'] = 'premium';
    $dt['currency'] = $product['currency'];
    $dt['pay_mothed'] = 'Cheque';
    $dt['invoice_num'] = empty($this->input->post('invoice_num')) ? '' : $this->input->post('invoice_num');
    $dt['bank_name'] = $this->input->post('bank_name');
    $dt['payor_name'] = $this->input->post('payor_name');
    $dt['cheque_number'] = $this->input->post('cheque_number');
    $dt['added'] = date('c');
    $dt['note'] = $payinfo;
    $dt['ispaid'] = 0;

    $commission_rate = $this->product_model->get_commission_rate($plan['product_short'], $plan['user_id']);
    if ((($plan['product_short'] == 'TOP') || ($plan['product_short'] == 'TOPN')) && ($plan['totalyears'] > 60)) {
      if ($commission_rate > 15) {
        $commission_rate -= 15;
      } else {
        $commission_rate = 0;
      }
    }
    if ($plan['product_short'] == 'TOP') {
      $commission_amount = ($premium - ($plan['tax'] * $premium / $plan['premium'])) * $commission_rate / 100.0;
    } else {
      $commission_amount = $premium * $commission_rate / 100.0;
    }
    $up_commission_rate = $this->product_model->get_up_commission_rate($plan['product_short']);
    $up_commission_amount = $premium * $up_commission_rate / 100.0;

    $dt['amount'] = $premium;
    $dt['rate'] = 100;
    $dt['pay_type'] = 'premium';
    $dt['premium_payment_id'] = 0;
    $payment_id = $this->payment_model->add($dt);
    $para = array(
      'plan_id' => $plan_id,
      'customer_id' => $plan['customer_id'],
      'payment_id' => $payment_id,
      'message' => $this->payment_model->logstr,
      'systemlog' => $this->payment_model->sqlstr
    );
    $this->log_model->activity('payment', $para);

    // up commission
    $dt['amount'] = $up_commission_amount;
    $dt['rate'] = $up_commission_rate;
    $dt['pay_type'] = 'up_commission';
    $dt['premium_payment_id'] = $payment_id;
    $up_commission_payment_id = $this->payment_model->add($dt);
    $para = array(
      'plan_id' => $plan_id,
      'customer_id' => $plan['customer_id'],
      'payment_id' => $up_commission_payment_id,
      'message' => $this->payment_model->logstr,
      'systemlog' => $this->payment_model->sqlstr
    );
    $this->log_model->activity('up_commission', $para);

    // commission
    $dt['amount'] = $commission_amount;
    $dt['rate'] = $commission_rate;
    $dt['pay_type'] = 'commission';
    $dt['premium_payment_id'] = $payment_id;
    if (($plan['product_short'] == 'OPL') || ($plan['product_short'] == 'JFVTC') || ($plan['product_short'] == 'JFR')) {
      $nowtm = time();
      $efftm = strtotime($plan['effective_date']);
      if ($nowtm <= $efftm) {
        if (($plan['sum_insured'] >= 100000) && ($plan['totaldays'] >= 365)) {
          if ($this->payment_model->adjust_commission_added_date($plan_id, $plan['effective_date'])) {
            $para = array(
              'plan_id' => $plan_id,
              'customer_id' => $plan['customer_id'],
              'payment_id' => 0,
              'message' => 'adjust apply time to effective date : ' . $plan_id . ' [ ' . $plan['effective_date'] . ' ]',
              'systemlog' => $this->payment_model->sqlstr
            );
            $this->log_model->activity('commission', $para);
          }
          $dt['added'] = $plan['effective_date'];
        } else {
          if ($this->payment_model->adjust_commission_added_back_date($plan_id, date('Y-m-d'))) {
            $para = array(
              'plan_id' => $plan_id,
              'customer_id' => $plan['customer_id'],
              'payment_id' => 0,
              'message' => 'adjust apply time to today : ' . $plan_id . ' [ ' . date('Y-m-d') . ' ]',
              'systemlog' => $this->payment_model->sqlstr
            );
            $this->log_model->activity('commission', $para);
          }
        }
      }
    }
    $commission_payment_id = $this->payment_model->add($dt);
    $para = array(
      'plan_id' => $plan_id,
      'customer_id' => $plan['customer_id'],
      'payment_id' => $commission_payment_id,
      'message' => $this->payment_model->logstr,
      'systemlog' => $this->payment_model->sqlstr
    );
    $this->log_model->activity('commission', $para);

    $history_id = 0;
    if (($history = $this->plan_history_model->get_plan_history_by_plan_id($plan_id)) && ($history["actualrate"] > 0)) {
      $history_id = $history["plan_history_id"];
    } else {
      // Add missing first record.
      if ($plan['status_id'] > 1) {
        $history_id = $this->plan_history_model->add($plan_id, $plan['status_id']);
      }
    }

    $para = array('payment_id' => $payment_id, 'payinfo' => $payinfo, 'commission_payment_id' => $commission_payment_id, 'status_id' => Plan_model::SOLD, 'policy' => $this->plan_model->get_policy_number($plan_id, 2));
    $this->plan_model->update($plan_id, $para);
    if ($history_id) {
      $this->plan_history_model->add_remove($history_id);
    }
    $this->plan_history_model->add($plan_id, Plan_model::SOLD);

    $para = array(
      'plan_id' => $plan_id,
      'customer_id' => $plan['customer_id'],
      'payment_id' => $payment_id,
      'message' => $this->plan_model->logstr,
      'systemlog' => $this->plan_model->sqlstr
    );
    $this->log_model->activity('plan', $para);
    // If in Quebec, send French version package
    $sendfrench = 0;
    if (($plan["province2"] == "QC") && in_array($plan["product_short"], $this->french_plan)) {
      $sendfrench = 1;
    }
    if (in_array($plan["product_short"], $this->with_price_plan)) {
      $this->sendpackage($plan_id, $sendfrench, array('withlogo' => 1, 'withprice' => 1));
    } else if (in_array($plan["product_short"], $this->without_price_plan)) {
      $this->sendpackage($plan_id, $sendfrench, array('withlogo' => 1, 'withprice' => 0));
    } else if ($sendfrench) {
      $this->sendpackage($plan_id, $sendfrench);
    }
  }

  function exportlogo($withlogo = 1)
  {
    $this->session->set_userdata('withlogo',  $withlogo);
    echo $withlogo ? 'Has Logo' : 'No Logo';
  }

  function exportprice($withprice = 1)
  {
    $this->session->set_userdata('withprice',  $withprice);
    echo $withprice ? 'With Price' : 'No Price';
  }

  private function psireturncommon($plan_id)
  {
    $this->load->model('psigate_model');
    $this->load->model('plan_model');
    if (!$plan_id) {
      die("Unknown");
    }
    $plan = $this->plan_model->get_plan_by_id($plan_id);
    if (!$plan) {
      die("Unknown data");
    }

    $para = array();
    $para['plan_id'] = $plan_id;
    $para['TransTime'] = $this->input->get('TransTime') ? $this->input->get('TransTime') : '';
    $para['OrderID'] = $this->input->get('OrderID') ? $this->input->get('OrderID') : '';
    $para['Approved'] = $this->input->get('Approved') ? $this->input->get('Approved') : '';
    $para['ReturnCode'] = $this->input->get('ReturnCode') ? $this->input->get('ReturnCode') : '';
    $para['ErrMsg'] = $this->input->get('ErrMsg') ? $this->input->get('ErrMsg') : '';
    $para['TaxTotal'] = $this->input->get('TaxTotal') ? $this->input->get('TaxTotal') : 0;
    $para['ShipTotal'] = $this->input->get('ShipTotal') ? $this->input->get('ShipTotal') : 0;
    $para['SubTotal'] = $this->input->get('SubTotal') ? $this->input->get('SubTotal') : 0;
    $para['FullTotal'] = $this->input->get('FullTotal') ? $this->input->get('FullTotal') : 0;
    $para['PaymentType'] = $this->input->get('PaymentType') ? $this->input->get('PaymentType') : '';
    $para['DebitType'] = $this->input->get('DebitType') ? $this->input->get('DebitType') : '';
    $para['CardNumber'] = $this->input->get('CardNumber') ? $this->input->get('CardNumber') : '';
    $para['CardExpMonth'] = $this->input->get('CardExpMonth') ? $this->input->get('CardExpMonth') : '';
    $para['CardExpYear'] = $this->input->get('CardExpYear') ? $this->input->get('CardExpYear') : '';
    $para['TransRefNumber'] = $this->input->get('TransRefNumber') ? $this->input->get('TransRefNumber') : '';
    $para['CardIDResult'] = $this->input->get('CardIDResult') ? $this->input->get('CardIDResult') : '';
    $para['IPResult'] = $this->input->get('IPResult') ? $this->input->get('IPResult') : '';
    $para['IPCity'] = $this->input->get('IPCity') ? $this->input->get('IPCity') : '';
    $para['IPRegion'] = $this->input->get('IPRegion') ? $this->input->get('IPRegion') : '';
    $para['IPCountry'] = $this->input->get('IPCountry') ? $this->input->get('IPCountry') : '';
    $para['AVSResult'] = $this->input->get('AVSResult') ? $this->input->get('AVSResult') : '';
    $para['IssuerName'] = $this->input->get('IssuerName') ? $this->input->get('IssuerName') : '';
    $para['IssuerConfCode'] = $this->input->get('IssuerConfCode') ? $this->input->get('IssuerConfCode') : '';
    $para['AcquirerCode'] = $this->input->get('AcquirerCode') ? $this->input->get('AcquirerCode') : '';
    $para['CustomerIssLang'] = $this->input->get('CustomerIssLang') ? $this->input->get('CustomerIssLang') : '';
    $para['TransType'] = $this->input->get('TransType') ? $this->input->get('TransType') : '';
    $para['rowdata'] = json_encode($this->input->get());

    $para['psigate_id'] = $this->psigate_model->add($para);

    return $para;
  }

  function psiok($plan_id = 0)
  {
    $psipara = $this->psireturncommon($plan_id);
    $this->load->model('product_model');
    $this->load->model('payment_model');

    $premium = (float)$psipara['FullTotal'];

    $plan = $this->plan_model->get_plan_by_id($plan_id);
    $product = $this->product_model->get_product($plan['product_short']);
    $dt = array();
    $dt['plan_id'] = $plan_id;
    $dt['currency'] = $product['currency'];
    $dt['pay_mothed'] = 'Credit Card';
    $dt['name'] = '';
    $dt['added'] = date('c');
    $dt['first5'] = '';
    $dt['last4'] = substr($psipara['CardNumber'], -4);
    $dt['expiry_month'] = $psipara['CardExpMonth'];
    $dt['expiry_year'] = $psipara['CardExpYear'];
    $dt['ispaid'] = 1;
    $commission_rate = $this->product_model->get_commission_rate($plan['product_short'], $plan['user_id']);
    if ((($plan['product_short'] == 'TOP') || ($plan['product_short'] == 'TOPN')) && ($plan['totalyears'] > 60)) {
      if ($commission_rate > 0.15) {
        $commission_rate -= 0.15;
      } else {
        $commission_rate = 0;
      }
    }
    if ($plan['product_short'] == 'TOP') {
      $commission_amount = ($premium - ($plan['tax'] * $premium / $plan['premium'])) * $commission_rate / 100.0;
    } else {
      $commission_amount = $premium * $commission_rate / 100.0;
    }

    $dt['amount'] = $premium;
    $dt['rate'] = 100;
    $dt['pay_type'] = 'premium';
    $dt['premium_payment_id'] = 0;
    $payment_id = $this->payment_model->add($dt);
    $para = array(
      'plan_id' => $plan_id,
      'customer_id' => $plan['customer_id'],
      'payment_id' => $payment_id,
      'message' => $this->payment_model->logstr,
      'systemlog' => $this->payment_model->sqlstr
    );
    $this->log_model->activity('payment', $para);

    // commission
    $dt['amount'] = $commission_amount;
    $dt['rate'] = $commission_rate;
    $dt['pay_type'] = 'commission';
    $dt['ispaid'] = 0;
    $dt['premium_payment_id'] = $payment_id;
    if (($plan['product_short'] == 'OPL') || ($plan['product_short'] == 'JFVTC') || ($plan['product_short'] == 'JFR')) {
      $nowtm = time();
      $efftm = strtotime($plan['effective_date']);
      if ($nowtm <= $efftm) {
        if (($plan['sum_insured'] >= 100000) && ($plan['totaldays'] >= 365)) {
          if ($this->payment_model->adjust_commission_added_date($plan_id, $plan['effective_date'])) {
            $para = array(
              'plan_id' => $plan_id,
              'customer_id' => $plan['customer_id'],
              'payment_id' => 0,
              'message' => 'adjust apply time to effective date : ' . $plan_id . ' [ ' . $plan['effective_date'] . ' ]',
              'systemlog' => $this->payment_model->sqlstr
            );
            $this->log_model->activity('commission', $para);
          }
          $dt['added'] = $plan['effective_date'];
        } else {
          if ($this->payment_model->adjust_commission_added_back_date($plan_id, date('Y-m-d'))) {
            $para = array(
              'plan_id' => $plan_id,
              'customer_id' => $plan['customer_id'],
              'payment_id' => 0,
              'message' => 'adjust apply time to today : ' . $plan_id . ' [ ' . date('Y-m-d') . ' ]',
              'systemlog' => $this->payment_model->sqlstr
            );
            $this->log_model->activity('commission', $para);
          }
        }
      }
    }
    $commission_payment_id = $this->payment_model->add($dt);
    $para = array(
      'plan_id' => $plan_id,
      'customer_id' => $plan['customer_id'],
      'payment_id' => $commission_payment_id,
      'message' => $this->payment_model->logstr,
      'systemlog' => $this->payment_model->sqlstr
    );
    $this->log_model->activity('commission', $para);

    $payinfo = "PSiGate Card: (" . $psipara['psigate_id'] . ") " . $psipara['CardNumber'] . " " . $psipara['CardExpMonth'] . "/" . $psipara['CardExpYear'];
    $para = array('payment_id' => $payment_id, 'payinfo' => $payinfo, 'commission_payment_id' => $commission_payment_id, 'status_id' => Plan_model::PAID, 'policy' => $this->plan_model->get_policy_number($plan_id, 2));
    $this->plan_model->update($plan_id, $para);
    $para = array(
      'plan_id' => $plan_id,
      'customer_id' => $plan['customer_id'],
      'payment_id' => $payment_id,
      'commission_payment_id' => $commission_payment_id,
      'message' => $this->plan_model->logstr,
      'systemlog' => $this->plan_model->sqlstr
    );
    $this->log_model->activity('plan', $para);
    redirect(base_url('plan/detail/' . $plan_id));
  }

  function psifail($plan_id = 0)
  {
    $para = $this->psireturncommon($plan_id);
    $this->load->model('product_model');
    $this->load->model('payment_model');

    $plan = $this->plan_model->get_plan_by_id($plan_id);
    if ($plan) {
      $para = array(
        'plan_id' => $plan_id,
        'customer_id' => $plan['customer_id'],
        'payment_id' => 0,
        'message' => 'payment fail',
        'systemlog' => json_encode($para)
      );
      $this->log_model->activity('payment', $para);
    }
    return $this->detail($plan_id, '', 'Payment Failed');
  }

  function snappay($plan_id = 0, $sekey = '')
  {
    log_message('debug', "snappay return: plan_id[" . $plan_id . "];sekey[" . $sekey . "]");
    // If in Quebec, send French version package
    $this->load->model('plan_model');
    $plan = $this->plan_model->get_plan_by_id($plan_id);
    if (empty($plan)) {
      log_message('debug', "snappay return: can not find policy");
      redirect('user/login');
    }
    $sendfrench = 0;
    if (($plan["province2"] == "QC") && in_array($plan["product_short"], $this->french_plan)) {
      $sendfrench = 1;
    }
    if (in_array($plan["product_short"], $this->with_price_plan)) {
      $this->sendpackage($plan_id, $sendfrench, array('withlogo' => 1, 'withprice' => 1));
    } else if (in_array($plan["product_short"], $this->without_price_plan)) {
      $this->sendpackage($plan_id, $sendfrench, array('withlogo' => 1, 'withprice' => 0));
    } else if ($sendfrench) {
      $this->sendpackage($plan_id, $sendfrench);
    }
    return $this->detail($plan_id, $sekey);
  }

	public function retry_payment() {
    $beuser = $this->func_model->verify_login();
    $this->load->model('plan_model');
    $this->load->model("monthly_payment_model");
    $monthly_payment_id = $this->input->get_post('id');

    $mp = $this->monthly_payment_model->get_by_id($monthly_payment_id);
    $data = [
      "status" => 1,
			"message" => "Unknown id: ".$monthly_payment_id
    ];
    if (empty($mp)) {
    } else if (empty($mp["plan_id"])) {
			$data["message"] = "Can not find monthly payment Record: ".$monthly_payment_id;
    } else if (empty($mp["pay_type"]) || empty($mp["paid"]) || !isset($mp["retry"]) || empty($mp["amount"])) {
			$data["message"] = "Payment Record has something wrong ".$monthly_payment_id;
    } else {
      $this->load->model('bambora_model');
      if ($msg = $this->bambora_model->do_payment($monthly_payment_id)) {
        $data["message"] = $msg;
      } else {
        $data["message"] = "OK";
        $data["status"] = 0;
      }
    }
    header('Content-Type: application/json');
    echo json_encode($data);
  }

  public function monthly_payoff($plan_id)
  {
    $this->load->model('plan_model');
    $this->load->model('monthly_payment_model');
    $this->load->model('bambora_model');

    $plan = $this->plan_model->get_plan_by_id($plan_id);
		$suser = $this->session->userdata('beuser');	// Check session
    if (empty($plan) || empty($suser) || ($plan["status_id"] != Plan_model::PAID)) {
      show_error("Can not do payoff");
    }

    $monthly_rc = $this->monthly_payment_model->get_by_plan_id($plan_id);
    if (empty($monthly_rc)) {
      show_error("Can not find monthly payment record");
    }

    $this->load->model('bambora_model');
		if ($msg = $this->bambora_model->do_payoff($plan_id)) {	// do_payment
      $data["message"] = $msg;
      show_error($msg);
    } else {
			redirect('plan/detail/'.$plan_id);
    }
  }

  private function generate_payment_captcha()
  {
    $first = rand(2, 9);
    $second = rand(2, 9);
    $this->session->set_userdata('payment_captcha_answer', $first + $second);
    return array(
      'question' => $first . ' + ' . $second
    );
  }

  private function validate_payment_captcha()
  {
    $expected = $this->session->userdata('payment_captcha_answer');
    $submitted = trim($this->input->post('payment_captcha_answer'));
    $this->session->unset_userdata('payment_captcha_answer');

    if (empty($expected)) {
      return FALSE;
    }

    return ($submitted !== '') && ((int)$submitted === (int)$expected);
  }

	public function detail($plan_id = 0, $sekey = '', $passerr = '') {
    $this->error = '';
    $defaultpay_type = '';
    if ($play_type = $this->input->post('play_type')) {
      $plan_id = $this->input->post('plan_id');
      $sekey = $this->input->post('sekey');
    }
    if (empty($plan_id)) {
      redirect(base_url('production'));
    }

    $this->load->model('customer_model');
    $this->load->model('plan_model');
    $this->load->model('product_model');
    $this->load->model('paytype_model');
    $this->load->model('status_model');
    $this->load->model('payment_model');
    $this->load->model('plan_history_model');
    $this->load->model('monthly_payment_model');
    $plan = $this->plan_model->get_plan_by_id($plan_id);
    $ismonthly = 0;
    if (empty($plan)) {
      redirect('user/login');
    }
    if ($plan['claim_flag'] > 0) {
      if (($plan['claim_flag'] > 1) || ($plan['claim_allow_by'] < 1)) {
        redirect('plan/edit/'.$plan_id);
      }
    }
    if (empty($sekey)) {
      $beuser = $this->func_model->verify_login(TRUE, TRUE);
      $this->session->unset_userdata('fromsekey');
    } else {
      $beuser = $this->user_model->get_user_by_id($plan['user_id']);
      if ($suser = $this->session->userdata('beuser')) {
        // Has login user
        if (($suser["user_id"] != $beuser["user_id"]) && ($suser['user_group_id'] > 100)) {
          show_error("This pay link is expired or has been used. Please contact your agent to Pay");
        }
      }
      if (strlen($sekey) > 32) {
        $monthlysekey = substr($sekey, 0, 7);
        if ("Monthly" == $monthlysekey) {
          $ismonthly = 1;
          $sekey = substr($sekey, 7);
        }
      }

      $key = $this->plan_model->get_plan_key($plan_id);
      if ($key != $sekey) {
        show_error("This pay link is expired or has been used. Please contact your agent to Pay");
        redirect('user/login');
      }
      $lateTm1 = strtotime($plan['last_update']) + 48 * 3600;
      $lateTm2 = strtotime($plan['effective_date']) + 23 * 3600 + 1800; // 23:30
      if ($lateTm1 > $lateTm2) {
        $lateTm1 = $lateTm2;
      }
      if ($plan['status_id'] != Plan_model::CHANGED) {
        if (time() > $lateTm1) {
          show_error("This pay link is expired. Please contact your agent to Pay");
        }
      }

      $this->session->set_userdata('beuser',  $beuser);
      $this->session->set_userdata('fromsekey',  1);
    }
    if (($beuser["user_group_id"] > 100) && ($beuser["user_id"] != $plan["user_id"])) {
      show_error("You can't access this policy detail");
    }

    if ($play_type = $this->input->post('play_type')) {
      if (($play_type != 'Confirm') && !$this->validate_payment_captcha()) {
        $this->error = "Please solve the security check correctly before paying.";
      }
      if (empty($this->error)) {
        if (!empty($sekey)) {
          if (empty($this->session->userdata('beuser')) && empty($this->session->userdata('vsuser'))) {
            redirect('user/login');
          }
        }

        $totalpaid = $this->payment_model->get_total_paid($plan_id, 'premium', $plan['apply_date']);
        $premium = preg_replace("/[^0-9\.-]/", "", $this->input->post('premium'));
        $premium = floatval($totalpaid) + floatval($premium);
        if (empty($this->input->post('premium')) && ($plan["status_id"] == Plan_model::CHANGED) && (abs($premium - floatval($plan['premium'])) < 0.001)) {
          // Confirm change
          $history_id = 0;
          if (($history = $this->plan_history_model->get_plan_history_by_plan_id($plan_id)) && ($history["actualrate"] > 0)) {
            $history_id = $history["plan_history_id"];
          } else {
            // Add missing first record.
            if ($plan['status_id'] > 1) {
              $history_id = $this->plan_history_model->add($plan_id, $plan['status_id']);
            }
          }

          $update_status_id = Plan_model::PAID;
          if ($last_pay = $this->payment_model->get_last_payment($plan_id, $plan['apply_date'])) {
            if (($last_pay["pay_mothed"] == 'Cash') && empty($last_pay["ispaid"])) {
              $update_status_id = Plan_model::SOLD;
            }
          }

          $this->plan_model->update($plan_id, array("status_id" => $update_status_id));
          $para = array(
            'plan_id' => $plan_id,
            'customer_id' => $plan['customer_id'],
            'payment_id' => 0,
            'message' => $this->plan_model->logstr,
            'systemlog' => $this->plan_model->sqlstr
          );
          $this->log_model->activity('plan', $para);
          if ($history_id) {
            $this->plan_history_model->add_remove($history_id);
          }
          if ($nid = $this->plan_history_model->add($plan_id, $update_status_id)) {
            // Remove payment_id, it should be no payment
            $this->plan_history_model->update($nid, array("note" => "plan condition change only"));
          }
        } else if (($premium - (float)$plan['premium']) > 0.001) {
          $this->error = "Pay amount has problem plase try again.";
        } else if ($play_type == 'Credit Card') {
          $this->credit_card();
          $defaultpay_type = 'Credit Card';
        } else if ($play_type == 'Cash') {
          $this->cash();
          $defaultpay_type = 'Cash';
          // } else if ($play_type == 'Ali') {
          //   // If in Quebec, send French version package
          //   if (($plan["province2"] == "QC") && in_array($plan["product_short"], $this->french_plan)) {
          //     $this->sendpackage($plan_id, 1);
          //   }
        } else if ($play_type == 'Cheque') {
          $this->cheque();
          $defaultpay_type = 'Cheque';
        }
        if (empty($this->error)) {
          redirect(base_url('plan/detail/' . $plan_id));
        }
      }
    }

    if (empty($passerr)) {
      $data['errormsg'] = $this->error;
    } else {
      $data['errormsg'] = $passerr;
    }
    $data['beuser'] = $beuser;
    $data['sekey'] = $sekey;
    $data['apply_date'] = date('Y-m-d');
    if ($play_type = $this->input->post('play_type')) {
      // Pay Action
      if (($plan['status_id'] == 3) && empty($this->session->userdata('user'))) {
        // Paid Status and Paied from User
        $this->load->model('mymail_model');
        $body  = "Dear " . $beuser['firstname'] . ",\r\n\r\n";
        $body .= "Your client has paid for the policy " . $plan['polcy'] . ". Please follow up with your client if necessary.\r\n\r\n";
        $body .= "Best Regards,\r\n";
        $body .= "JF Insurance Agency Group Inc.\r\n";
        $body .= "15 Wertheim Court, Suite #501\r\n";
        $body .= "Richmond Hill, ON L4B 3H7\r\n";
        $body .= "Tel: 905-707-1512  Fax: 905-707-1513\r\n";
        $body .= "Website: www.jfgroup.ca\r\n";
        $this->mymail_model->send_mymail($beuser['email'], 'Your client has paid for the policy ' . $plan['policy'], $body, array(), 'JF Insurance', 'text');
      }
    }

    if (($plan['status_id'] < 2) && ($beuser['user_group_id'] > 100)) {
      // Before Sold
      $para = array();
      $para['plan_id'] = $plan['plan_id'];
      $para['product_short'] = $plan['product_short'];
      $para['apply_date'] = date('Y-m-d');
      $para['effective_date'] = $plan['effective_date'];
      $para['expiry_date'] = $plan['expiry_date'];
      $para['isfamilyplan'] = $plan['isfamilyplan'];
      $para['sum_insured'] = $plan['sum_insured'];
      $para['deductible_amount'] = $plan['deductible_amount'];
      $para['rate_options'] = $plan['rate_options'];
      $para['holiday_rate'] = $plan['holiday_rate'];
      $para['spouse'] = $plan['spouse'];
      $para['stable_condition'] = $plan['stable_condition'];
      $para['holiday_rate'] = $plan['holiday_rate'];
      $para['birthday'] = $this->customer_model->get_max_birthday($plan['customer_id'], $plan['isfamilyplan'], $plan['product_short']);
      $para['number_customer'] = $this->customer_model->get_number_customer($plan['customer_id'], $plan['isfamilyplan']);
      $premiumarr = $this->product_model->get_premium($para);
      if (!empty($premiumarr) && !empty($premiumarr['premium']) && ((float)$premiumarr['premium'] != (float)$plan['premium'])) {
        $para = array('premium' => $premiumarr['premium'], 'dailyrate' => $premiumarr['dailyrate'], 'totaldays' => $premiumarr['totaldays'], 'totalyears' => $premiumarr['totalyears']);
        $this->plan_model->update($plan['plan_id'], $para);
        $plan = $this->plan_model->get_plan_by_id($plan['plan_id']);
        $para = array(
          'plan_id' => $plan_id,
          'customer_id' => $plan['customer_id'],
          'payment_id' => 0,
          'message' => $this->plan_model->logstr,
          'systemlog' => $this->plan_model->sqlstr
        );
        $this->log_model->activity('plan', $para);
      }
    } else {
      $data['apply_date'] = $plan['apply_date'];
    }
    if ($plan["monthlypay"] == 1) {
      $plan['monthly_payment'] = $this->monthly_payment_model->get_by_plan_id($plan["plan_id"]);
      if ($monthlypay_data = $this->monthly_payment_model->get_monthlypay_data($plan["plan_id"])) {
        $data['monthly_status'] = $this->monthly_payment_model->get_monthly_status($plan, $monthlypay_data);
        $data['monthly_paid'] = $monthlypay_data["paid_premium"];
        $data['monthly_unpay'] = $monthlypay_data["premium"] - $monthlypay_data["paid_premium"];
        $data['monthly_unpay_count'] = round($data['monthly_unpay'] / $monthlypay_data["monthly_pay"]);
        $data['monthly_data'] = $monthlypay_data;
      }
      if (($data['monthly_unpay'] > 0) && ($data['monthly_unpay_count'] > 0)) {
        $data["monthly_pay_full_url"] = base_url("plan/monthly_payoff") . "/" . $plan_id;
      }
    }

    $data['plan'] = $plan;
    $data['retry_payment_url'] = base_url("plan/retry_payment");
    $data['plan_cancel_date'] = '';
    $data['plan_refund_date'] = '';

    if ($plan['status_id'] == Plan_model::CANCEL) {
      $data['plan_cancel_date'] = $this->payment_model->get_cancel_date($plan['plan_id']);
    }
    if ($plan['status_id'] == Plan_model::REFUND) {
      $data['plan_refund_date'] = $plan['refund_date'];
    }
    $product = $this->product_model->get_product($plan['product_short']);
    $data['plan_full_name'] = $product ? $product['full_name'] : '';

    $data['customer'] = $this->customer_model->get_customer_by_id($plan['customer_id']);
    $data['customers'] = $this->customer_model->get_customer_by_parent_id($plan['customer_id']);

    if (empty($sekey)) {
      if ($beuser['user_group_id'] < 100) {
        $data['paytype_list'] = $this->paytype_model->paytype_list();
      } else {
        $data['paytype_list'] = explode(",", trim($beuser['pay_type']));
      }
    } else {
      $data['paytype_list'] = $this->paytype_model->paytype_default();
      $paytype_list = explode(",", trim($beuser['pay_type']));
      foreach ($data['paytype_list'] as $key => $pty) {
        if (!in_array($pty, $paytype_list)) {
          unset($data['paytype_list'][$key]);
        }
      }
      $data['paytype_list'] = array_values($data['paytype_list']);
    }
    $data['payurl'] = base_url('plan/detail/' . $plan_id . '/' . $this->plan_model->get_plan_key($plan_id));
    $data['paymonthlyurl'] = "";
    $data['payurltm'] = "";
    if (empty($sekey) && empty($isvsuser) && (((((time() - strtotime($plan['last_update'])) < (48 * 3600)) && ($plan['effective_date'] >= date("Y-m-d"))) && ($plan['status_id'] == Plan_model::QUOTE)) || ($plan['status_id'] == Plan_model::CHANGED))) {
      $lateTm1 = strtotime($plan['last_update']) + 48 * 3600;
      $lateTm2 = strtotime($plan['effective_date']) + 23 * 3600 + 1800; // 23:30
      if ($lateTm1 > $lateTm2) {
        $lateTm1 = $lateTm2;
      }
      $data['payurltm'] = date("Y-m-d H:i", $lateTm1);
    }
    $data['active_url'] = current_url();
    //$data['psi_active_url'] = 'https://stagingcheckout.psigate.com/HTMLPost/HTMLMessenger';
    $data['psi_active_url'] = 'https://checkout.psigate.com/HTMLPost/HTMLMessenger';
    $data['psi_thanks_url'] = base_url('plan/psiok/' . $plan_id);
    $data['psi_nothanks_url'] = base_url('plan/psifail/' . $plan_id);
    $data['get_ali_url'] = base_url("plan/get_ali_url/" . $plan_id);
    $data['StoreKey'] = 'JohnsonFuIns2017081018581'; //  'merchantcardcapture200024';
    $data['CustomerIP'] = $this->input->ip_address();

    $data['status_list'] = $this->status_model->status_list();
    $days = $this->product_model->getDays('today', $plan['effective_date']);
    $data['payment_total'] = $plan['premium'] - $this->payment_model->get_total_paid($plan['plan_id'], 'premium', $plan['apply_date']);
    /* Can't update status to PAID when payment ispaid = 0 !!!
		if (empty($data['payment_total']) && ($plan['status_id'] == Plan_model::SOLD)) {
			$this->plan_model->update($plan_id, array('status_id' => Plan_model::PAID));
			$data['plan']['status_id'] = Plan_model::PAID;
		}
		*/
    if (!empty($data['payment_total']) && ($days < 1) && ($beuser['user_group_id'] > 100)) {
      $data['error_message'] = "You have to pay before Effective date.";
      $data['payment_total'] = '';
    }
    $captcha = $this->generate_payment_captcha();
    $data['payment_captcha_question'] = $captcha['question'];
    $data['defaultpay_type'] = $defaultpay_type;
    $display = 1;
    if (!empty($sekey)) {
      $display = 0;
    }
    if (empty($defaultpay_type)) {
      if (in_array('Credit Card', $data['paytype_list'])) {
        $data['credit_dis'] = $display;
        $data['pay_type'] = 'Credit Card';
        $display = 0;
      }
      if (in_array('Cheque', $data['paytype_list'])) {
        $data['cheque_dis'] = $display;
        $data['pay_type'] = 'Cheque';
        $display = 0;
      }
      if (in_array('Ali', $data['paytype_list'])) {
        $data['ali_dis'] = $display;
        $data['pay_type'] = 'Ali';
        $display = 0;
      }
      if (in_array('Cash', $data['paytype_list'])) {
        $data['cash_dis'] = $display;
        $data['pay_type'] = 'Cash';
        $display = 0;
      }
    } else {
      $data['credit_dis'] = 0;
      $data['cheque_dis'] = 0;
      $data['cash_dis'] = 0;
      $data['pay_type'] = $defaultpay_type;
      if ($data['pay_type'] == 'Credit Card') {
        $data['credit_dis'] = $display;
      } else if ($data['pay_type'] == 'Cheque') {
        $data['cheque_dis'] = $display;
      } else if ($data['pay_type'] == 'Ali') {
        $data['ali_dis'] = $display;
      } else if ($data['pay_type'] == 'Cash') {
        $data['cash_dis'] = $display;
      }
    }

    // Refund special
    $data['used_days'] = 0;
    if ($data['plan']['status_id'] == 6) {
      $data['used_days'] = $this->product_model->getDays($data['plan']['effective_date'], $data['plan']['refund_date']);
    }

    $data['policy_user'] = $this->user_model->get_user_by_id($plan['user_id']);
    $data['pdf_url'] = base_url('plan/pdf/' . $plan['plan_id']);
    $data['print_card_url'] = '';
    $data['print_receipt_url'] = '';
    $data['cancel_letter_url'] = '';
    $data['refund_letter_url'] = '';
    $data['plan_url'] = '';
    $data['sendpackage_url'] = '';
    if ($plan['status_id'] >= 2) {
      if ($plan['status_id'] == 5) {
        // Cancel
        if (($plan['product_short'] != 'JUS') && ($plan['product_short'] != 'NUS')) {
          $data['cancel_letter_url'] = base_url('plan/cancelprint/' . $plan['plan_id']);
        }
      } else if ($plan['status_id'] == 6) {
        // Refund
        if (($plan['product_short'] != 'JUS') && ($plan['product_short'] != 'NUS')) {
          $data['refund_letter_url'] = base_url('plan/refundprint/' . $plan['plan_id']);
        }
      } else {
        $data['print_card_url'] = base_url('plan/card/' . $plan['plan_id']);
        $data['print_receipt_url'] = base_url('plan/receipt/' . $plan['plan_id']);
        if ($beuser['user_group_id'] < 100) {
          $data['plan_url'] = base_url('plan/edit/' . $plan['plan_id']);
        }
        $data['sendpackage_url'] = base_url("plan/sendpackage/" . $plan['plan_id']);
      }
    } else {
      if ($this->session->userdata('user')) {
        $data['plan_url'] = base_url('plan/edit/' . $plan['plan_id']);
      }
    }

    $data['title_txt'] = 'Policy';
    $data['isvsuser'] = 0;
    if ($vsuser = $this->session->userdata('vsuser')) {
      $this->load->model('myhome_model');
      $myhome = $this->myhome_model->get_myhome($vsuser['user_id']);
      if (!empty($myhome['logo'])) {
        $data['myhomelogo'] = base_url('agent/img') . '/' . $myhome['logo'];
      }

      if (!empty($myhome['qr'])) {
        $data['myqr'] = base_url('agent/img') . '/' . $myhome['qr'];
      }

      $data['paytype_list'] = $this->paytype_model->paytype_default();
      $data['isvsuser'] = 1;

      $data['top_menu'] = '';
      $data['menu'] = '';
    } else {
      $data['top_menu'] = $this->menu_model->load_top_menu();
      $data['menu'] = $this->menu_model->load_meun();
    }
    $data['csrf'] = array(
      'name' => $this->security->get_csrf_token_name(),
      'value' => $this->security->get_csrf_hash()
    );

    $data['defaultpay_type'] = $defaultpay_type;
    $data['export_logo_url'] = base_url('plan/exportlogo') . "/";
    $data['export_price_url'] = base_url('plan/exportprice') . "/";
    $data['export_logo_price_option'] = FALSE;
    if (empty($sekey)) {
      if (($beuser['user_group_id'] < 100) || ($beuser['user_id'] == 3744)) $data['export_logo_price_option'] = TRUE;
    }
    $data['isprocessplan'] = 1;
    $this->load->model('html_model');
    $data['html_model'] = $this->html_model;
    if ($data['plan']['product_short'] == 'OPL') {
      $data['insurable_options'] = $this->load->view('plan/detail_opl', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JFVTC') {
      $data['insurable_options'] = $this->load->view('plan/detail_opl', $data, TRUE);
      if (($plan['status_id'] == Plan_model::QUOTE) && ($plan['sum_insured'] >= 100000) && ($plan['totaldays'] >= 365) && empty($plan['isfamilyplan'])) {
        $product = $this->product_model->get_product($plan['product_short']);
        $today = date("Y-m-d");
        if ($plan["effective_date"] == $today) {
          $month_amount = number_format($plan['premium'] / 12, 2, ".", "");
          $first_amount = number_format($month_amount * 3 + $this->monthly_payment_model->admin_fee, 2, ".", "");
          $data['recurrent'] = [$first_amount, $month_amount, 9, $this->monthly_payment_model->admin_fee];
        } else {
          $month_amount = number_format($plan['premium'] / 12, 2, ".", "");
          $first_amount = number_format($month_amount * 2 + $this->monthly_payment_model->admin_fee, 2, ".", "");
          $data['recurrent'] = [$first_amount, $month_amount, 10, $this->monthly_payment_model->admin_fee];
        }
        $data['paymonthlyurl'] = base_url('plan/detail/' . $plan_id . '/Monthly' . $this->plan_model->get_plan_key($plan_id));
        $data["monthly_pay_url"] = base_url("plan/monthly_pay/" . $plan['plan_id']);
        // $data['monthly_pay_url2'] = $this->createCheckoutLink($product["merchent_id"], $product["hash_key"], $first_amount, $plan_id);
      }
    } else if ($data['plan']['product_short'] == 'JFR') {
      $data['insurable_options'] = $this->load->view('plan/detail_opl', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JUS') {
      $data['insurable_options'] = $this->load->view('plan/detail_jus', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'NUS') {
      $data['insurable_options'] = $this->load->view('plan/detail_jus', $data, TRUE);
    } else if (($data['plan']['product_short'] == 'JES') || ($data['plan']['product_short'] == 'JFPL') || ($data['plan']['product_short'] == 'JFSL') || ($data['plan']['product_short'] == 'JFGD') || ($data['plan']['product_short'] == 'TCS') || ($data['plan']['product_short'] == 'JFOS') || ($data['plan']['product_short'] == 'JESP') || ($data['plan']['product_short'] == 'JFE') || ($data['plan']['product_short'] == 'JFS') || ($data['plan']['product_short'] == 'BHS')) {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if (($data['plan']['product_short'] == 'JFC') || ($data['plan']['product_short'] == 'JFP')) {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else {
      $data['insurable_options'] = $this->load->view('plan/detail_other', $data, TRUE);
      $data['isprocessplan'] = 0;
    }

    $data['card_number'] = $this->input->post('card_number');
    $data['card_name'] = $this->input->post('card_name');
    $data['expiry_month'] = $this->input->post('expiry_month');
    $data['expiry_year'] = $this->input->post('expiry_year');
    $data['card_cvv'] = $this->input->post('card_cvv');

    $data['show_history'] = 0;
    if ($this->session->userdata('user') && ($beuser['user_group_id'] < 100)) {
      $this->load->model('payment_model');
      $data['show_history'] = 1;
      $data['payment_tables'] = $this->payment_model->history_tables;
    }
    $data['get_activelog_history_url'] = base_url("plan/get_activelog_history/" . $plan['plan_id']);
    $data['get_payment_history_url'] = base_url("plan/get_payment_history/" . $plan['plan_id']);
    $data['payhistory_url'] = base_url("plan/payhistory/" . $plan['plan_id']);
    $data['makepay_url'] = base_url("payment/makepay");
    $data['revert_url'] = base_url("payment/revert") . "/";
    if ($plan['claim_flag'] == 1) {
      $data['error_message'] = '<strong>The insured(s) have had previous claim(s). Please confirm the policy eligibility and any pre-existing conditions with insured(s).</strong>';
    }

    $this->session->set_userdata('withlogo', 1);
    if (($beuser['user_group_id'] != 103) && ($beuser['user_group_id'] != 106)) {
      $this->session->set_userdata('withprice', 1);
    } else {
      $this->session->set_userdata('withprice', 0);
    }
    $this->load->model('html_model');
    $data['html_model'] = $this->html_model;

    if (empty($sekey)) {
      if (($data['plan']['product_short'] == 'TOP') || ($data['plan']['product_short'] == 'TOPN')) {
        $this->load->model('customer_model');
        $data['toppackagename'] = $this->toppackagename;
        $data['firstname'] = '';
        if ($customer = $this->customer_model->get_customer_by_id($plan['customer_id'])) {
          $data['firstname'] = empty($customer['firstname'])?'':$customer['firstname'];
        }
        $data['suite_number'] = $plan['suite_number'];
        $data['street_name'] = $plan['street_name'];
        $data['street_number'] = $plan['street_number'];
        $data['city'] = $plan['city'];
        $data['province2'] = $plan['province2'];
        $data['postcode'] = $plan['postcode'];
        $data['popRefund'] = $this->load->view('plan/refund_addr', $data, TRUE);
        $this->load->common('plan/top/detail', $data);
      } else {
        $this->load->model('customer_model');
        $data['firstname'] = '';
        if ($customer = $this->customer_model->get_customer_by_id($plan['customer_id'])) {
          $data['firstname'] = empty($customer['firstname'])?'':$customer['firstname'];
        }
        $data['suite_number'] = $plan['suite_number'];
        $data['street_name'] = $plan['street_name'];
        $data['street_number'] = $plan['street_number'];
        $data['city'] = $plan['city'];
        $data['province2'] = $plan['province2'];
        $data['postcode'] = $plan['postcode'];
        $data['popRefund'] = $this->load->view('plan/refund_addr', $data, TRUE);
        $this->load->common('plan/detail', $data);
      }
    } else {
      if (($data['plan']['product_short'] == 'TOP') || ($data['plan']['product_short'] == 'TOPN')) {
        $data['toppackagename'] = $this->toppackagename;
        $this->load->view('plan/top/detail2', $data);
      } else {
        $data["ismonthly"] = $ismonthly;
        $this->load->view('plan/detail2', $data);
      }
    }
  }

	public function createCheckoutLink($merchantId, $hashKey, $amount, $plan_id, $monthly_payment_id) {
    $params = [
      'merchant_id' => $merchantId,
      'trnAmount' => $amount,
        'trnOrderNumber' => $plan_id."-".$monthly_payment_id,
      'trnType' => "P",
      'ref1' => "monthly",
      'ref2' => (string)$plan_id,
      'ref3' => (string)$monthly_payment_id,
      'ref4' => "web",
    ];
    $paraString = http_build_query($params);
    $hashString = $paraString . $hashKey;
    $hash = md5($hashString);
    $checkoutUrl = "https://web.na.bambora.com/scripts/payment/payment.asp?" . $paraString . '&hashValue='.$hash;
    return $checkoutUrl;
  }

	public function monthly_pay($plan_id = 0) {
    $this->error = '';
    if (empty($plan_id)) {
      redirect('user/login');
    }

    $this->load->model('customer_model');
    $this->load->model('plan_model');
    $this->load->model('product_model');
    $this->load->model('paytype_model');
    $this->load->model('status_model');
    $this->load->model('payment_model');
    $this->load->model('plan_history_model');
    $this->load->model('monthly_payment_model');

    $plan = $this->plan_model->get_plan_by_id($plan_id);
    if (empty($plan) || ($plan["status_id"] > 1)) {
      redirect('user/login');
    }
    if (($plan['claim_flag'] > 1) && ($plan['claim_allow_by'] < 1)) {
      redirect('plan/form');
    }
    $beuser = $this->func_model->verify_login(TRUE, TRUE);
    $this->session->unset_userdata('fromsekey');
    if (($beuser["user_group_id"] > 100) && ($beuser["user_id"] != $plan["user_id"])) {
      show_error("You can't access this policy detail");
    }
    $data['beuser'] = $beuser;
    $data['plan'] = $plan;
    $today = date("Y-m-d");
    if ($plan["effective_date"] == $today) {
      $month_amount = number_format($plan['premium'] / 12, 2, ".", "");
      $first_amount = number_format($month_amount * 3 + $this->monthly_payment_model->admin_fee, 2, ".", "");
      $pay_times = 9;
      $admin_fee = $this->monthly_payment_model->admin_fee;
    } else {
      $month_amount = number_format($plan['premium'] / 12, 2, ".", "");
      $first_amount = number_format($month_amount * 2 + $this->monthly_payment_model->admin_fee, 2, ".", "");
      $pay_times = 10;
      $admin_fee = $this->monthly_payment_model->admin_fee;
    }

    if (empty($admin_fee)) {
      // Some error happened
      show_error("0 admint fee");
    }
    $monthly_payment_id = $this->monthly_payment_model->create_payment_records($plan["plan_id"], $first_amount, $month_amount, $pay_times, $plan["effective_date"], $admin_fee);
    if (!is_numeric($monthly_payment_id)) {
      // Some error happened
      show_error($monthly_payment_id);
    } else {
      $this->plan_model->update($plan_id, ['monthlypay' => 1]);
    }
    $data['month_amount'] = $month_amount;
    $data['first_amount'] = $first_amount;
    $data['pay_times'] = $pay_times;
    $data['admin_fee'] = $admin_fee;

    $product = $this->product_model->get_product($plan['product_short']);
    $data['product'] = $product;
    $data['plan_full_name'] = $product ? $product['full_name'] : '';

    $data['monthly_pay_url'] = $this->createCheckoutLink($product["merchent_id"], $product["hash_key"], $first_amount, $plan_id, $monthly_payment_id);
    $data['payurltm'] = "";
    $data['back_url'] = base_url('plan/detail/' . $plan_id);
    $data['get_plan_status_url'] = base_url("plan/get_plan_status/" . $plan_id);
    $data['CustomerIP'] = $this->input->ip_address();

    $data['title_txt'] = 'Policy';
    $data['top_menu'] = '';
    $data['menu'] = '';
    $data['csrf'] = array(
      'name' => $this->security->get_csrf_token_name(),
      'value' => $this->security->get_csrf_hash()
    );
    $this->load->model('html_model');
    $data['html_model'] = $this->html_model;

    $this->load->common('plan/monthly', $data);
  }

	function get_plan_status($plan_id) {
    // $beuser = $this->func_model->verify_login();
    $this->load->model('plan_model');
    if ($plan_id) {
      if ($plan = $this->plan_model->get_plan_by_id($plan_id)) {
        if ($plan["status_id"] == Plan_model::QUOTE) {
          if ($plan["monthlypay"] == 1) {
            $this->load->model('monthly_payment_model');
            if ($monthlypay_rc = $this->monthly_payment_model->get_first_payment($plan_id)) {
              if ($monthlypay_rc["paid"] != 0) {
                die("Payment Failed");
              }
            }
          }
          die("WAIT");
        } else if (($plan["status_id"] == Plan_model::PAID) || ($plan["status_id"] == Plan_model::SOLD)) {
          die("OK");
        }
        die("Unknown Plan status");
      }
      die("Unknown Plan");
    }
    die("Unknown Plan ID");
  }

  public function sendpackage($plan_id = 0, $sendfrenchemail = 0, $para = array())
  {
    $beuser = $this->func_model->verify_login(TRUE);
    $this->load->model('plan_model');
    $this->load->model("monthly_payment_model");

    if (empty($plan_id)) {
      $plan_id = $this->input->post('plan_id');
    }
    if (empty($plan_id)) {
      redirect('user/login');
    }
    $plan = $this->plan_model->get_plan_by_id($plan_id);
    if (empty($plan)) {
      redirect('user/login');
    }
    if ($sendfrenchemail) {
      // Check is Quebec customer or not
      if (($plan['province2'] != 'QC') || (($plan["status_id"] != Plan_model::PAID) && ($plan["status_id"] != Plan_model::SOLD))) {
        // Not in Quebec, do nothing
        return;
      }
    }

    $data['beuser'] = $beuser;
    $data['plan'] = $plan;
    if (!empty($plan["monthlypay"])) {
      if ($mp = $this->monthly_payment_model->get_monthlypay_data($plan_id)) {
        $data['monthly_data'] = $mp;
        $data['monthly_record'] = $this->monthly_payment_model->get_by_plan_id($plan_id);
      }
    }
    $data['pdf_enable'] = empty($beuser['pdf_product']) ? array() : json_decode($beuser['pdf_product']);
    $data['emailaddr'] = $plan['contact_email'];
    $data['disable_price'] = false;
    $disablePriceArr = array(4968,4942,2151,2626,4258,798,339,3698,3799);
    if (in_array($beuser['user_id'], $disablePriceArr)) {
      $data['disable_price'] = true;
    }

    if ($this->input->post()) {
      $post = $this->input->post();
    } else if ($para) {
      $post = $para;
    }
    if ($post || $sendfrenchemail) {
      $emailaddr = $this->input->post('emailaddr');
      $withbatch = 0;
      if ($beuser['user_group_id'] < 100) {
        $data['withlogo'] = isset($post['withlogo'])?$post['withlogo']:0;
        $data['withprice'] = isset($post['withprice'])?$post['withprice']:0;
        $withbatch = $this->input->post('withbatch');
      } else {
        $data['withlogo'] = 1;
        if (($beuser['user_group_id'] != 103) && ($beuser['user_group_id'] != 106)) {
          $data['withprice'] = 1;
        } else {
          $data['withprice'] = 0;
        }
      }
      if ($data['disable_price']) {
        $data['withprice'] = 0;
      }
      $data['sendfrench'] = $this->input->post('sendfrench');
      $data['asagent'] = $this->input->post('asagent');
      if ($sendfrenchemail) {
        $data['sendfrench'] = 1;
      }
      if (!empty($emailaddr)) {
        $data['emailaddr'] = $emailaddr;
      }
      $this->load->model('verify_model');
      if ($this->verify_model->isEmail($data['emailaddr'])) {
        $this->load->model('customer_model');
        $this->load->model('product_model');
        $this->load->model('paytype_model');
        $this->load->model('status_model');
        $this->load->model('payment_model');
        $product = $this->product_model->get_product($plan['product_short']);
        $data['payment'] = '';
        if ($plan['payment_id']) {
          $data['payment'] = $this->payment_model->get_payment_by_id($plan['payment_id'], $plan['apply_date']);
        }
        $data['plan_full_name'] = $product ? $product['full_name'] : $plan['product_short'];
        $data['customer'] = $this->customer_model->get_customer_by_id($data['plan']['customer_id']);
        $data['customers'] = $this->customer_model->get_customer_by_parent_id($data['plan']['customer_id']);
        $data['paytype_list'] = $this->paytype_model->paytype_list();
        $data['status_list'] = $this->status_model->status_list();
        $this->load->model('html_model');
        $data['html_model'] = $this->html_model;

        if ($plan['user_id']) {
          $data['user'] = $this->user_model->get_user_by_id($plan['user_id']);
        }
        if ($data['plan']['product_short'] == 'OPL') {
          $data['insurable_options'] = $this->load->view('plan/detail_opl', $data, TRUE);
          $data['special_note'] = $this->load->view('plan/pdf_note_opl', $data, TRUE);
          $files = array(
            'OPL_Policy.pdf' => DOWNLOADDIR . 'OPL_Policy.pdf',
            'OPL_Claim_Procedure.pdf' => DOWNLOADDIR . 'OPL_Claim_Procedure.pdf',
            'OPL_Consent_Form.pdf' => DOWNLOADDIR . 'OPL_Consent_Form.pdf',
            'OPL_Claim_Form.pdf' => DOWNLOADDIR . 'OPL_Claim_Form.pdf',
            'OPL_Brochure.pdf' => DOWNLOADDIR . 'OPL_Brochure.pdf'
          );
        } else if ($data['plan']['product_short'] == 'JFVTC') {
          if ($data['sendfrench']) {
            $files = array(
              'JFVTC_Policy.pdf' => DOWNLOADDIR . 'JFVTC_Policy_French.pdf',
              'JFVTC_Claim_Procedure.pdf' => DOWNLOADDIR . 'JFVTC_Claim_Procedure_French.pdf',
              'JFVTC_Claim_Form.pdf' => DOWNLOADDIR . 'JFVTC_Claim_Form_French.pdf',
              'JFVTC_Brochure.pdf' => DOWNLOADDIR . 'JFVTC_Brochure_French.pdf'
            );
            if (!empty($plan["monthlypay"])) {
              $files['JFVTC_Policy.pdf'] = DOWNLOADDIR . 'JFVTC_Policy_Monthly_French.pdf';
            } else if ($plan['effective_date'] < '2023-05-01') {
              $files['JFVTC_Policy.pdf'] = DOWNLOADDIR . 'JFVTC_Policy_French_old.pdf';
            }
          } else {
            $files = array(
              'JFVTC_Policy.pdf' => DOWNLOADDIR . 'JFVTC_Policy.pdf',
              'JFVTC_Claim_Procedure.pdf' => DOWNLOADDIR . 'JFVTC_Claim_Procedure.pdf',
              'JFVTC_Claim_Form.pdf' => DOWNLOADDIR . 'JFVTC_Claim_Form.pdf',
              'JFVTC_Brochure.pdf' => DOWNLOADDIR . 'JFVTC_Brochure.pdf'
            );
            if (!empty($plan["monthlypay"])) {
              $files['JFVTC_Policy.pdf'] = DOWNLOADDIR . 'JFVTC_Policy_Monthly.pdf';
            } else if ($plan['effective_date'] < '2023-05-01') {
              $files['JFVTC_Policy.pdf'] = DOWNLOADDIR . 'JFVTC_Policy_old.pdf';
            }
          }
        } else if ($data['plan']['product_short'] == 'JFR') {
          if ($data['sendfrench']) {
            $files = array(
              'JFR_Policy.pdf' => DOWNLOADDIR . 'JFR_Policy_French.pdf',
              'JFR_Claim_Procedure.pdf' => DOWNLOADDIR . 'JFR_Clinic_Map_French.pdf',
              'JFR_Claim_Form.pdf' => DOWNLOADDIR . 'JFR_Claim_Form_French.pdf',
              'JFR_Brochure.pdf' => DOWNLOADDIR . 'JFR_Brochure_French.pdf'
            );
          } else {
            $data['insurable_options'] = $this->load->view('plan/detail_opl', $data, TRUE);
            $data['special_note'] = $this->load->view('plan/pdf_note_jfr', $data, TRUE);
            $files = array(
              'JFR_Policy.pdf' => DOWNLOADDIR . 'JFR_Policy.pdf',
              'JFR_Claim_Procedure.pdf' => DOWNLOADDIR . 'JFR_Claim_Procedure.pdf',
              'JFR_Consent_Form.pdf' => DOWNLOADDIR . 'JFR_Consent_Form.pdf',
              'JFR_Claim_Form.pdf' => DOWNLOADDIR . 'JFR_Claim_Form.pdf',
              'JFR_Brochure.pdf' => DOWNLOADDIR . 'JFR_Brochure.pdf'
            );
          }
        } else if ($data['plan']['product_short'] == 'JUS') {
          $data['insurable_options'] = $this->load->view('plan/detail_jus', $data, TRUE);
          $data['special_note'] = $this->load->view('plan/pdf_note_jus', $data, TRUE);
          $files = array(
            'JUS_Brochure.pdf' => DOWNLOADDIR . 'JUS_Brochure.pdf'
          );
        } else if ($data['plan']['product_short'] == 'NUS') {
          $data['insurable_options'] = $this->load->view('plan/detail_jus', $data, TRUE);
          $data['special_note'] = $this->load->view('plan/pdf_note_nus', $data, TRUE);
          $files = array(
            'NUS_Brochure.pdf' => DOWNLOADDIR . 'NUS_Brochure.pdf'
          );
        } else if ($data['plan']['product_short'] == 'JFS') {
          if ($data['sendfrench']) {
            $files = array(
              'JFS_Policy.pdf' => DOWNLOADDIR . 'JFS_Policy_French.pdf',
              'JFS_Claim_Form.pdf' => DOWNLOADDIR . 'JFS_Claim_Form_French.pdf',
              'JFS_Clinic_Map.pdf' => DOWNLOADDIR . 'JFS_Clinic_Map_French.pdf',
              'JFS_Benefit_Summary.pdf' => DOWNLOADDIR . 'JFS_Benefit_Summary_French.pdf',
              'JFS_Brochure.pdf' => DOWNLOADDIR . 'JFS_Brochure_French.pdf',
            );
          } else {
            $data['special_note'] = $this->load->view('plan/pdf_note_jes', $data, TRUE);
            $files = array(
              'JFS_Policy.pdf' => DOWNLOADDIR . 'JFS_Policy.pdf',
              'JFS_Claim_Form.pdf' => DOWNLOADDIR . 'JFS_Claim_Form.pdf',
              'JFS_Clinic_Map.pdf' => DOWNLOADDIR . 'JFS_Clinic_Map.pdf',
              'JFS_Benefit_Summary.pdf' => DOWNLOADDIR . 'JFS_Benefit_Summary.pdf',
              'JFS_Brochure.pdf' => DOWNLOADDIR . 'JFS_Brochure.pdf',
            );
          }
        } else if ($data['plan']['product_short'] == 'JFE') {
          $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
          $data['special_note'] = $this->load->view('plan/pdf_note_jes', $data, TRUE);
          $files = array(
            'JFE_Policy.pdf' => DOWNLOADDIR . 'JFE_Policy.pdf',
            'JFE_Claim_Form.pdf' => DOWNLOADDIR . 'JFE_Claim_Form.pdf',
            'JFE_Clinic_Map.pdf' => DOWNLOADDIR . 'JFE_Clinic_Map.pdf',
          );
        } else if ($data['plan']['product_short'] == 'BHS') {
          $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
          $data['special_note'] = $this->load->view('plan/pdf_note_jes', $data, TRUE);
          $files = array(
            'BHS_Policy.pdf' => DOWNLOADDIR . 'BHS_Policy.pdf',
            'BHS_Claim_Form.pdf' => DOWNLOADDIR . 'BHS_Claim_Form.pdf',
            'BHS_Clinic_Map.pdf' => DOWNLOADDIR . 'BHS_Clinic_Map.pdf',
          );
        } else if ($data['plan']['product_short'] == 'JES') {
          if ($data['sendfrench']) {
            $files = array(
              'JES_Policy.pdf' => DOWNLOADDIR . 'JES_Policy_French.pdf',
              'JES_Claim_Form.pdf' => DOWNLOADDIR . 'JES_Claim_Form_French.pdf',
              'JES_Clinic_Map.pdf' => DOWNLOADDIR . 'JES_Clinic_Map_French.pdf',
              'JES_Brochure.pdf' => DOWNLOADDIR . 'JES_Brochure_French.pdf'
            );
          } else {
            $data['special_note'] = $this->load->view('plan/pdf_note_jes', $data, TRUE);
            $files = array(
              'JES_Policy.pdf' => DOWNLOADDIR . 'JES_Policy.pdf',
              'JES_Claim_Form.pdf' => DOWNLOADDIR . 'JES_Claim_Form.pdf',
              'JES_Clinic_Map.pdf' => DOWNLOADDIR . 'JES_Clinic_Map.pdf',
              'JES_Brochure.pdf' => DOWNLOADDIR . 'JES_Brochure.pdf'
            );
          }
        } else if ($data['plan']['product_short'] == 'JFPL') {
          if ($data['sendfrench']) {
            $files = array(
              'JFPL_Policy.pdf' => DOWNLOADDIR . 'JFPL_Policy_French.pdf',
              'JFPL_Claim_Form.pdf' => DOWNLOADDIR . 'JFPL_Claim_Form_French.pdf',
              'JFPL_Clinic_Map.pdf' => DOWNLOADDIR . 'JFPL_Clinic_Map_French.pdf',
              'JFPL_Benefit_Summary.pdf' => DOWNLOADDIR . 'JFPL_Benefit_Summary_French.pdf',
            );
            if ($plan['effective_date'] < '2023-01-01') {
              $files['JFPL_Policy.pdf'] = DOWNLOADDIR . 'JFPL_Policy_French_old.pdf';
            }
          } else {
            $data['special_note'] = $this->load->view('plan/pdf_note_jes', $data, TRUE);
            $files = array(
              'JFPL_Policy.pdf' => DOWNLOADDIR . 'JFPL_Policy.pdf',
              'JFPL_Claim_Form.pdf' => DOWNLOADDIR . 'JFPL_Claim_Form.pdf',
              'JFPL_Clinic_Map.pdf' => DOWNLOADDIR . 'JFPL_Clinic_Map.pdf',
              'JFPL_Benefit_Summary.pdf' => DOWNLOADDIR . 'JFPL_Benefit_Summary.pdf'
            );
            if ($plan['effective_date'] < '2023-01-01') {
              $files['JFPL_Policy.pdf'] = DOWNLOADDIR . 'JFPL_Policy_old.pdf';
            }
          }
        } else if ($data['plan']['product_short'] == 'JFSL') {
          $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
          $data['special_note'] = $this->load->view('plan/pdf_note_jes', $data, TRUE);
          $files = array(
            'JFSL_Policy.pdf' => DOWNLOADDIR . 'JFSL_Policy.pdf',
            'JFSL_Claim_Form.pdf' => DOWNLOADDIR . 'JFSL_Claim_Form.pdf',
            'JFSL_Clinic_Map.pdf' => DOWNLOADDIR . 'JFSL_Clinic_Map.pdf',
            'JFSL_Benefit_Summary.pdf' => DOWNLOADDIR . 'JFSL_Benefit_Summary.pdf'
          );
        } else if ($data['plan']['product_short'] == 'JFGD') {
          if ($data['sendfrench']) {
            $files = array(
              'JFGD_Policy.pdf' => DOWNLOADDIR . 'JFGD_Policy_French.pdf',
              'JFGD_Claim_Form.pdf' => DOWNLOADDIR . 'JFGD_Claim_Form_French.pdf',
              'JFGD_Clinic_Map.pdf' => DOWNLOADDIR . 'JFGD_Clinic_Map_French.pdf',
              'JFGD_Benefit_Summary.pdf' => DOWNLOADDIR . 'JFGD_Benefit_Summary_French.pdf',
              'JFGD_Brochure.pdf' => DOWNLOADDIR . 'JFGD_Brochure_French.pdf'
            );
          } else {
            $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
            $data['special_note'] = $this->load->view('plan/pdf_note_jes', $data, TRUE);
            $files = array(
              'JFGD_Policy.pdf' => DOWNLOADDIR . 'JFGD_Policy.pdf',
              'JFGD_Claim_Form.pdf' => DOWNLOADDIR . 'JFGD_Claim_Form.pdf',
              'JFGD_Clinic_Map.pdf' => DOWNLOADDIR . 'JFGD_Clinic_Map.pdf',
              'JFGD_Benefit_Summary.pdf' => DOWNLOADDIR . 'JFGD_Benefit_Summary.pdf'
            );
          }
        } else if ($data['plan']['product_short'] == 'TCS') {
          $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
          $data['special_note'] = $this->load->view('plan/pdf_note_jes', $data, TRUE);
          $files = array(
            'TCS_Policy.pdf' => DOWNLOADDIR . 'TCS_Policy.pdf',
            'TCS_Claim_Form.pdf' => DOWNLOADDIR . 'TCS_Claim_Form.pdf',
            'TCS_Clinic_Map.pdf' => DOWNLOADDIR . 'TCS_Clinic_Map.pdf',
            'TCS_Benefit_Summary.pdf' => DOWNLOADDIR . 'TCS_Benefit_Summary.pdf',
            'TCS_Brochure.pdf' => DOWNLOADDIR . 'TCS_Brochure_French.pdf'
          );
        } else if ($data['plan']['product_short'] == 'JFOS') {
          if ($data['sendfrench']) {
            $files = array(
              'JFOS_Policy.pdf' => DOWNLOADDIR . 'JFOS_Policy_French.pdf',
              'JFOS_Claim_Form.pdf' => DOWNLOADDIR . 'JFOS_Claim_Form_French.pdf',
              'JFOS_Clinic_Map.pdf' => DOWNLOADDIR . 'JFOS_Clinic_Map_French.pdf',
              'JFOS_Benefit_Summary.pdf' => DOWNLOADDIR . 'JFOS_Benefit_Summary_French.pdf',
              'JFOS_Brochure.pdf' => DOWNLOADDIR . 'JFOS_Brochure_French.pdf'
            );
          } else {
            $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
            $data['special_note'] = $this->load->view('plan/pdf_note_jes', $data, TRUE);
            $files = array(
              'JFOS_Policy.pdf' => DOWNLOADDIR . 'JFOS_Policy.pdf',
              'JFOS_Claim_Form.pdf' => DOWNLOADDIR . 'JFOS_Claim_Form.pdf',
              'JFOS_Clinic_Map.pdf' => DOWNLOADDIR . 'JFOS_Clinic_Map.pdf',
              'JFOS_Benefit_Summary.pdf' => DOWNLOADDIR . 'JFOS_Benefit_Summary.pdf'
            );
          }
        } else if ($data['plan']['product_short'] == 'JESP') {
          if ($data['sendfrench']) {
            $files = array(
              'JESP_Policy.pdf' => DOWNLOADDIR . 'JESP_Policy_French.pdf',
              'JESP_Claim_Form.pdf' => DOWNLOADDIR . 'JESP_Claim_Form_French.pdf',
              'JESP_Brochure.pdf' => DOWNLOADDIR . 'JESP_Brochure_French.pdf'
            );
          } else {
            $data['special_note'] = $this->load->view('plan/pdf_note_jes', $data, TRUE);
            $files = array(
              'JESP_Policy.pdf' => DOWNLOADDIR . 'JESP_Policy.pdf',
              'JESP_Claim_Form.pdf' => DOWNLOADDIR . 'JESP_Claim_Form.pdf',
              'JESP_Brochure.pdf' => DOWNLOADDIR . 'JESP_Brochure.pdf'
            );
          }
        } else if ($data['plan']['product_short'] == 'JFC') {
          $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
          $data['special_note'] = $this->load->view('plan/pdf_note_jfc', $data, TRUE);
          $files = array(
            'JFC_Policy.pdf' => DOWNLOADDIR . 'JFC_Policy.pdf',
            'JFC_Claim_Form.pdf' => DOWNLOADDIR . 'JFC_Claim_Form.pdf',
            'JFC_Brochure.pdf' => DOWNLOADDIR . 'JFC_Brochure.pdf'
          );
        } else if ($data['plan']['product_short'] == 'JFP') {
          $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
          $data['special_note'] = $this->load->view('plan/pdf_note_jfc', $data, TRUE);
          $files = array(
            'JFP_Policy.pdf' => DOWNLOADDIR . 'JFP_Policy.pdf',
            'JFP_Claim_Form.pdf' => DOWNLOADDIR . 'JFP_Claim_Form.pdf',
            'JFP_Brochure.pdf' => DOWNLOADDIR . 'JFP_Brochure.pdf'
          );
        } else if ($data['plan']['product_short'] == 'TOPN') {
          if ($data['sendfrench']) {
            $files = array(
              'TOPN_Policy.pdf' => DOWNLOADDIR . 'TOPN_Policy_French.pdf',
              'TOPN_Claim_Form.pdf' => DOWNLOADDIR . 'TOPN_Claim_Form_French.pdf',
              'TOPN_Brochure.pdf' => DOWNLOADDIR . 'TOPN_Brochure_French.pdf'
            );
          } else {
            $data['special_note'] = $this->load->view('plan/top/pdf_note_top', $data, TRUE);
            $files = array(
              'TOPN_Policy.pdf' => DOWNLOADDIR . 'TOPN_Policy.pdf',
              'TOPN_Claim_Form.pdf' => DOWNLOADDIR . 'TOPN_Claim_Form.pdf',
              'TOPN_Brochure.pdf' => DOWNLOADDIR . 'TOPN_Brochure.pdf'
            );
          }
        } else if ($data['plan']['product_short'] == 'TOP') {
          // package: all_inclusive, single_medical_plan, annual_plan, optional_plan
          $files = array();
          if ($data['sendfrench']) {
            if ($data['plan']['package'] == 'all_inclusive') {
              $files = array(
                'TOP_Policy.pdf' => DOWNLOADDIR . 'TOP_Policy_French.pdf',
                'TOP_Baggage_Claim_Form.pdf' => DOWNLOADDIR . 'TOP_Baggage_Claim_Form_French.pdf',
                'TOP_Cancellation_Claim_Form.pdf' => DOWNLOADDIR . 'TOP_Cancellation_Claim_Form_French.pdf',
                'TOP_Medical_Claim_Form.pdf' => DOWNLOADDIR . 'TOP_Medical_Claim_Form_French.pdf',
                'TOP_Benefit_Summary.pdf' => DOWNLOADDIR . 'TOP_Benefit_Summary_French.pdf',
                'TOP_Brochure.pdf' => DOWNLOADDIR . 'TOP_Brochure_French.pdf'
              );
            } else if ($data['plan']['package'] == 'single_medical_plan') {
              $files = array(
                'TOP_Policy.pdf' => DOWNLOADDIR . 'TOP_Policy_French.pdf',
                'TOP_Medical_Claim_Form.pdf' => DOWNLOADDIR . 'TOP_Medical_Claim_Form_French.pdf',
                'TOP_Benefit_Summary.pdf' => DOWNLOADDIR . 'TOP_Benefit_Summary_French.pdf',
                'TOP_Brochure.pdf' => DOWNLOADDIR . 'TOP_Brochure_French.pdf'
              );
              if (!empty($data['plan']['trip_cancellation_ck'])) {
                $files['TOP_Cancellation_Claim_Form.pdf'] = DOWNLOADDIR . 'TOP_Cancellation_Claim_Form_French.pdf';
              }
            } else if ($data['plan']['package'] == 'annual_plan') {
              $files = array(
                'TOP_Policy.pdf' => DOWNLOADDIR . 'TOP_Policy_French.pdf',
                'TOP_Medical_Claim_Form.pdf' => DOWNLOADDIR . 'TOP_Medical_Claim_Form_French.pdf',
                'TOP_Benefit_Summary.pdf' => DOWNLOADDIR . 'TOP_Benefit_Summary_French.pdf',
                'TOP_Brochure.pdf' => DOWNLOADDIR . 'TOP_Brochure_French.pdf'
              );
            } else /* if ($data['plan']['package'] == 'optional_plan') */ {
              $files = array(
                'TOP_Policy.pdf' => DOWNLOADDIR . 'TOP_Policy_French.pdf',
                'TOP_Benefit_Summary.pdf' => DOWNLOADDIR . 'TOP_Benefit_Summary_French.pdf',
                'TOP_Brochure.pdf' => DOWNLOADDIR . 'TOP_Brochure_French.pdf'
              );
              if (!empty($data['plan']['trip_cancellation_ck'])) {
                $files['TOP_Cancellation_Claim_Form.pdf'] = DOWNLOADDIR . 'TOP_Cancellation_Claim_Form_French.pdf';
              }
            }
          } else {
            $data['special_note'] = $this->load->view('plan/top/pdf_note_top', $data, TRUE);
            if ($data['plan']['package'] == 'all_inclusive') {
              $files = array(
                'TOP_Policy.pdf' => DOWNLOADDIR . 'TOP_Policy.pdf',
                'TOP_Baggage_Claim_Form.pdf' => DOWNLOADDIR . 'TOP_Baggage_Claim_Form.pdf',
                'TOP_Cancellation_Claim_Form.pdf' => DOWNLOADDIR . 'TOP_Cancellation_Claim_Form.pdf',
                'TOP_Medical_Claim_Form.pdf' => DOWNLOADDIR . 'TOP_Medical_Claim_Form.pdf',
                'TOP_Benefit_Summary.pdf' => DOWNLOADDIR . 'TOP_Benefit_Summary.pdf',
                'TOP_Brochure.pdf' => DOWNLOADDIR . 'TOP_Brochure.pdf'
              );
            } else if ($data['plan']['package'] == 'single_medical_plan') {
              $files = array(
                'TOP_Policy.pdf' => DOWNLOADDIR . 'TOP_Policy.pdf',
                'TOP_Medical_Claim_Form.pdf' => DOWNLOADDIR . 'TOP_Medical_Claim_Form.pdf',
                'TOP_Benefit_Summary.pdf' => DOWNLOADDIR . 'TOP_Benefit_Summary.pdf',
                'TOP_Brochure.pdf' => DOWNLOADDIR . 'TOP_Brochure.pdf'
              );
              if (!empty($data['plan']['trip_cancellation_ck'])) {
                $files['TOP_Cancellation_Claim_Form.pdf'] = DOWNLOADDIR . 'TOP_Cancellation_Claim_Form.pdf';
              }
            } else if ($data['plan']['package'] == 'annual_plan') {
              $files = array(
                'TOP_Policy.pdf' => DOWNLOADDIR . 'TOP_Policy.pdf',
                'TOP_Medical_Claim_Form.pdf' => DOWNLOADDIR . 'TOP_Medical_Claim_Form.pdf',
                'TOP_Benefit_Summary.pdf' => DOWNLOADDIR . 'TOP_Benefit_Summary.pdf',
                'TOP_Brochure.pdf' => DOWNLOADDIR . 'TOP_Brochure.pdf'
              );
            } else /* if ($data['plan']['package'] == 'optional_plan') */ {
              $files = array(
                'TOP_Policy.pdf' => DOWNLOADDIR . 'TOP_Policy.pdf',
                'TOP_Benefit_Summary.pdf' => DOWNLOADDIR . 'TOP_Benefit_Summary.pdf',
                'TOP_Brochure.pdf' => DOWNLOADDIR . 'TOP_Brochure.pdf'
              );
              if (!empty($data['plan']['trip_cancellation_ck'])) {
                $files['TOP_Cancellation_Claim_Form.pdf'] = DOWNLOADDIR . 'TOP_Cancellation_Claim_Form.pdf';
              }
            }
          }
        } else {
          $data['insurable_options'] = $this->load->view('plan/detail_other', $data, TRUE);
        }

        $policy_file = tempnam("/tmp", "Policy");
        //$policy_file = "C:\Users\Administrator\AppData\Local\Temp\Policy";
        $data['title_txt'] = 'Policy';
        $data['style'] = $this->load->view('common/pdf_style', $data, TRUE);
        $data['hadheaderfooter'] = 0;
        if ($data['plan']['product_short'] == 'JFVTC') {
          $mpdf = new mPDF('c', 'A4', 0, '', $mgl = 0, $mgr = 0, $mgt = 25, $mgb = 10, $mgh = 10, $mgf = 0, $orientation = 'P');
          if ($data['withlogo']) {
            $mpdf->SetHTMLHeader('<img style="width:100%;" src="' . base_url() . 'image/pdf_header.png" />');
          }
          $data['hadheaderfooter'] = 1;
          if ($data['sendfrench']) {
            $html = $this->load->view('plan/pdf_OR_visitor_french', $data, TRUE);
          } else {
            $html = $this->load->view('plan/pdf_jfvtc', $data, TRUE);
          }
        } else if (($data['plan']['product_short'] == 'JFPL') || ($data['plan']['product_short'] == 'JFGD') || ($data['plan']['product_short'] == 'TCS') || ($data['plan']['product_short'] == 'JFOS') || ($data['plan']['product_short'] == 'JFSL')) {
          $mpdf = new mPDF('c', 'A4', 0, '', $mgl = 0, $mgr = 0, $mgt = 15, $mgb = 0, $mgh = 0, $mgf = 0, $orientation = 'P');
          if ($data['withlogo']) {
            $mpdf->SetHTMLHeader('<img style="width:100%;" src="' . base_url() . 'image/pdf_header.png" />');
          }
          // $mpdf->SetHTMLFooter('<img style="width:100%;" src="'.base_url().'image/pdf_footer.png" />');
          $data['hadheaderfooter'] = 1;
          if ($data['sendfrench']) {
            $html = $this->load->view('plan/pdf_OR_student_french', $data, TRUE);
          } else {
            $html = $this->load->view('plan/pdf', $data, TRUE);
          }
        } else {
          $mpdf = new mPDF('c');
          $data['hadheaderfooter'] = 1;
          if ($data['sendfrench']) {
            if (($data['plan']['product_short'] == 'JES') || ($data['plan']['product_short'] == 'JESP') || ($data['plan']['product_short'] == 'JFS')) {
              $html = $this->load->view('plan/pdf_berkley_student_french', $data, TRUE);
            } else if ($data['plan']['product_short'] == 'JFR') {
              $html = $this->load->view('plan/pdf_jfr_french', $data, TRUE);
            } else if (($data['plan']['product_short'] == 'TOP') || ($data['plan']['product_short'] == 'TOPN')) {
              $html = $this->load->view('plan/pdf_berkley_visitor_french', $data, TRUE);
            } else {
              $data['hadheaderfooter'] = 0;
              $html = $this->load->view('plan/pdf', $data, TRUE);
            }
          } else {
            $data['hadheaderfooter'] = 0;
            $html = $this->load->view('plan/pdf', $data, TRUE);
          }
        }
        $mpdf->writeHTML($html);
        $mpdf->Output($policy_file, 'F');
        $this->load->model('mymail_model');
        if ($data['sendfrench']) {
          $body = $this->load->view('mail/package_french', $data, TRUE);
          $title = "Confirmation d'assurance - " . $plan['policy'] . " - " . $data['customer']['firstname'] . " " . $data['customer']['lastname'];
        } else {
          $body = $this->load->view('mail/package', $data, TRUE);
          $title = "Confirmation of Insurance - " . $plan['policy'] . " - " . $data['customer']['firstname'] . " " . $data['customer']['lastname'];
        }
        if (($data['plan']['product_short'] == 'TOP') && empty($data['sendfrench'])) {
          if (($data['plan']['package'] == 'single_medical_plan') || ($data['plan']['package'] == 'all_inclusive') || ($data['plan']['package'] == 'annual_plan')) {
            $top_add_file = tempnam("/tmp", "Additional");
            $mpdf = new mPDF('c', 'A4', 0, '', $mgl = 0, $mgr = 0, $mgt = 15, $mgb = 0, $mgh = 0, $mgf = 0, $orientation = 'P');
            $mpdf->SetHTMLHeader('<img style="width:100%;" src="' . base_url() . 'image/pdf_header.png" />');
            $html = $this->load->view('plan/top/pdf_additional', $data, TRUE);
            $mpdf->writeHTML($html);
            $mpdf->Output($top_add_file, 'F');
            $files['TOP_VisaLetter.pdf'] = $top_add_file;
          }
        } else if (($data['plan']['product_short'] == 'TOPN') && empty($data['sendfrench'])) {
          $top_add_file = tempnam("/tmp", "Additional");
          $mpdf = new mPDF('c', 'A4', 0, '', $mgl = 0, $mgr = 0, $mgt = 15, $mgb = 0, $mgh = 0, $mgf = 0, $orientation = 'P');
          $mpdf->SetHTMLHeader('<img style="width:100%;" src="' . base_url() . 'image/pdf_header.png" />');
          $html = $this->load->view('plan/top/pdf_additional', $data, TRUE);
          $mpdf->writeHTML($html);
          $mpdf->Output($top_add_file, 'F');
          $files['TOPN_VisaLetter.pdf'] = $top_add_file;
        }
        if ($plan["status_id"] > 1) {
          $files['policy_confirmation.pdf'] = $policy_file;
        } else {
          $files['policy_quotation.pdf'] = $policy_file;
        }
        $files['policy_card.pdf'] = $this->card($plan_id, true);

        $sendok = $this->mymail_model->send_mymail($data['emailaddr'], $title, $body, $files, $from = 'JF Insurance', 'text');
        unlink($policy_file);
        if ($sendfrenchemail) {
          return;
        }

        if ($sendok) {
          if ($withbatch) {
            die("OK");
          }
          redirect('plan');
        } else {
          $data['error_message'] = "Something wrong with send email";
        }
      } else {
        $data['error_message'] = "Please input valid email address";
      }
    }
    if ($sendfrenchemail) {
      return;
    }

    $data['action_url'] = base_url('plan/sendpackage');
    $data['plan_id'] = $plan['plan_id'];
    $data['plan_batch'] = array();
    if ($plan['batch_number'] > 0) {
      $data['plan_batch'] = $this->plan_model->plan_search(array('batch_number' => $plan['batch_number']), 550);
    }

    $data['title_txt'] = 'Policy';
    $data['top_menu'] = $this->menu_model->load_top_menu();
    $data['menu'] = $this->menu_model->load_meun();
    $data['show_french'] = (($plan["province2"] == "QC") || ($plan["user_id"] == 4275)) && in_array($plan["product_short"], $this->french_plan);
    $data['csrf'] = array(
      'name' => $this->security->get_csrf_token_name(),
      'value' => $this->security->get_csrf_hash()
    );
    $this->load->model('html_model');
    $data['html_model'] = $this->html_model;

    $this->load->common('plan/sendpackage', $data);
  }

  public function pdf($plan_id)
  {
    $beuser = $this->func_model->verify_login(TRUE, TRUE);
    $this->load->model('customer_model');
    $this->load->model('plan_model');
    $this->load->model('product_model');
    $this->load->model('paytype_model');
    $this->load->model('status_model');
    $this->load->model('payment_model');
    $this->load->model("monthly_payment_model");
    $plan = $this->plan_model->get_plan_by_id($plan_id);
    if (empty($plan)) {
      redirect('user/login');
    }

    $data['beuser'] = $beuser;
    $data['plan'] = $plan;
    if (!empty($plan["monthlypay"])) {
      if ($mp = $this->monthly_payment_model->get_monthlypay_data($plan_id)) {
        $data['monthly_data'] = $mp;
        $data['monthly_record'] = $this->monthly_payment_model->get_by_plan_id($plan_id);
      }
    }
    $data['pdf_enable'] = empty($beuser['pdf_product']) ? array() : json_decode($beuser['pdf_product']);
    $data['payment'] = '';
    if ($plan['payment_id']) {
      $data['payment'] = $this->payment_model->get_payment_by_id($plan['payment_id']);
    }
    $data['user'] = '';
    if ($plan['user_id']) {
      $data['user'] = $this->user_model->get_user_by_id($plan['user_id']);
    }
    $product = $this->product_model->get_product($plan['product_short']);
    $data['plan_full_name'] = $product ? $product['full_name'] : $plan['product_short'];
    $data['customer'] = $this->customer_model->get_customer_by_id($data['plan']['customer_id']);
    $data['customers'] = $this->customer_model->get_customer_by_parent_id($data['plan']['customer_id']);
    $data['paytype_list'] = $this->paytype_model->paytype_list();
    $data['status_list'] = $this->status_model->status_list();
    $data['withlogo'] = $this->session->userdata('withlogo');
    $data['withprice'] = $this->session->userdata('withprice');
    $disablePriceArr = array(4968,4942,2151,2626,4258,798,339,3698,3799);
    if (in_array($beuser['user_id'], $disablePriceArr)) {
      $data['withprice'] = 0;
    } else if (($beuser['user_group_id'] == 103) || ($beuser['user_group_id'] == 106)) {
      $data['withprice'] = 0;
    }
    $this->load->model('html_model');
    $data['html_model'] = $this->html_model;

    if ($data['plan']['product_short'] == 'OPL') {
      $data['insurable_options'] = $this->load->view('plan/detail_opl', $data, TRUE);
      $data['special_note'] = $this->load->view('plan/pdf_note_opl', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JFR') {
      $data['insurable_options'] = $this->load->view('plan/detail_opl', $data, TRUE);
      $data['special_note'] = $this->load->view('plan/pdf_note_jfr', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JUS') {
      $data['insurable_options'] = $this->load->view('plan/detail_jus', $data, TRUE);
      $data['special_note'] = $this->load->view('plan/pdf_note_jus', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'NUS') {
      $data['insurable_options'] = $this->load->view('plan/detail_jus', $data, TRUE);
      $data['special_note'] = $this->load->view('plan/pdf_note_nus', $data, TRUE);
    } else if (($data['plan']['product_short'] == 'JFS') || ($data['plan']['product_short'] == 'JFE') || ($data['plan']['product_short'] == 'BHS')) {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
      $data['special_note'] = $this->load->view('plan/pdf_note_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JES') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
      $data['special_note'] = $this->load->view('plan/pdf_note_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JFPL') {
      $data['insurable_options'] = $this->load->view('plan/detail_jfpl', $data, TRUE);
      $data['special_note'] = $this->load->view('plan/pdf_note_jfpl', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JFSL') {
      $data['insurable_options'] = $this->load->view('plan/detail_jfpl', $data, TRUE);
      $data['special_note'] = $this->load->view('plan/pdf_note_jfpl', $data, TRUE);
    } else if (($data['plan']['product_short'] == 'JFGD') || ($data['plan']['product_short'] == 'TCS') || ($data['plan']['product_short'] == 'JFOS')) {
      $data['insurable_options'] = $this->load->view('plan/detail_jfpl', $data, TRUE);
      $data['special_note'] = $this->load->view('plan/pdf_note_jfpl', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JESP') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
      $data['special_note'] = $this->load->view('plan/pdf_note_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JFC') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
      $data['special_note'] = $this->load->view('plan/pdf_note_jfc', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JFP') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
      $data['special_note'] = $this->load->view('plan/pdf_note_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'TOPN') {
      $data['insurable_options'] = '';
      $data['toppackagename'] = $this->topnpackagename;
      $data['special_note'] = $this->load->view('plan/top/pdf_note_top', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'TOP') {
      $data['insurable_options'] = '';
      $data['toppackagename'] = $this->toppackagename;
      $data['special_note'] = $this->load->view('plan/top/pdf_note_top', $data, TRUE);
    } else {
      $data['insurable_options'] = $this->load->view('plan/detail_other', $data, TRUE);
      $data['special_note'] = " ";
    }

    $data['title_txt'] = $this->lang->line("Policy");
    $data['customer_product_name'] = $this->product_model->get_product_customize_name($beuser['user_id'], $data['plan']['product_short']);
    $data['style'] = $this->load->view('common/pdf_style', $data, TRUE);
    $data['hadheaderfooter'] = 0;
    if ($data['plan']['product_short'] == 'JFVTC') {
      $mpdf = new mPDF('+aCJK', 'A4', 0, '', $mgl = 0, $mgr = 0, $mgt = 15, $mgb = 0, $mgh = 0, $mgf = 0, $orientation = 'P');
      if ($plan['status_id'] < 2) {
        $mpdf->SetWatermarkText($this->lang->line("QUOTE"), 0.1);
        $mpdf->showWatermarkText = true;
      } else if (($plan['status_id'] != 2) && ($plan['status_id'] != 3)) {
        $mpdf->SetWatermarkText($this->lang->line("INVALID"), 0.1);
        $mpdf->showWatermarkText = true;
      }
      $data['hadheaderfooter'] = 1;
      $html = $this->load->view('plan/pdf_jfvtc', $data, TRUE);
      if ($data['withlogo']) {
        $mpdf->SetHTMLHeader('<img style="width:100%;" src="' . base_url() . 'image/pdf_header.png" />');
      }
      // $mpdf->SetHTMLFooter('<img style="width:100%;" src="'.base_url().'image/pdf_footer.png" />');
    } else if (($data['plan']['product_short'] == 'JFPL') || ($data['plan']['product_short'] == 'JFGD') || ($data['plan']['product_short'] == 'TCS') || ($data['plan']['product_short'] == 'JFOS') || ($data['plan']['product_short'] == 'JFSL')) {
      $mpdf = new mPDF('+aCJK', 'A4', 0, '', $mgl = 0, $mgr = 0, $mgt = 15, $mgb = 0, $mgh = 0, $mgf = 0, $orientation = 'P');
      if ($plan['status_id'] < 2) {
        $mpdf->SetWatermarkText($this->lang->line("QUOTE"), 0.1);
        $mpdf->showWatermarkText = true;
      } else if (($plan['status_id'] != 2) && ($plan['status_id'] != 3)) {
        $mpdf->SetWatermarkText($this->lang->line("INVALID"), 0.1);
        $mpdf->showWatermarkText = true;
      }
      $data['hadheaderfooter'] = 1;
      $html = $this->load->view('plan/pdf', $data, TRUE);
      if ($data['withlogo']) {
        $mpdf->SetHTMLHeader('<img style="width:100%;" src="' . base_url() . 'image/pdf_header.png" />');
      }
      // $mpdf->SetHTMLFooter('<img style="width:100%;" src="'.base_url().'image/pdf_footer.png" />');
    } else {
      $mpdf = new mPDF('+aCJK');
      if ($plan['status_id'] < 2) {
        $mpdf->SetWatermarkText($this->lang->line("QUOTE"), 0.1);
        $mpdf->showWatermarkText = true;
      } else if (($plan['status_id'] != 2) && ($plan['status_id'] != 3)) {
        $mpdf->SetWatermarkText($this->lang->line("INVALID"), 0.1);
        $mpdf->showWatermarkText = true;
      }
      $html = $this->load->view('plan/pdf', $data, TRUE);
    }
    $mpdf->autoLangToFont = true;
    $mpdf->autoScriptToLang = true;
    $mpdf->writeHTML($html);
    $mpdf->Output("Policy.pdf", "I");
  }

  /**
   * Cancel Letter
   * 
   * @param integer $plan_id
   */
  public function cancel($plan_id = 0)
  {
    $beuser = $this->func_model->verify_login(TRUE);
    $this->load->model('plan_model');
    $this->load->model('plan_history_model');

    if (empty($plan_id)) {
      $plan_id = $this->input->post('plan_id');
    }
    if (empty($plan_id)) {
      redirect('user/login');
    }
    $plan = $this->plan_model->get_plan_by_id($plan_id);
    if (empty($plan)) {
      redirect('user/login');
    }
    if (($plan['status_id'] != Plan_model::SOLD) && ($plan['status_id'] != Plan_model::PAID)) {
      redirect('plan/detail/' . $plan_id);
    }
    $this->load->model('product_model');
    $this->load->model('monthly_payment_model');
    $product = $this->product_model->get_product($plan['product_short']);

    $data['beuser'] = $beuser;
    $data['plan'] = $plan;
    $data['admin_fee'] = 0;
    if (!empty($plan["monthlypay"])) {
      if ($mp = $this->monthly_payment_model->get_monthlypay_data($plan_id)) {
        $data['monthly_data'] = $mp;
        $data['monthly_record'] = $this->monthly_payment_model->get_by_plan_id($plan_id);
      }
    }

    if ($this->input->post()) {
      $admin_fee = floatval($this->input->post('admin_fee'));
      $added_admin_fee = 0;
      if (empty($data['monthly_data'])) {
        $refund_amount = floatval($this->input->post('refund_amount'));
        $total_amount = $refund_amount - $admin_fee;
      } else {
        $added_admin_fee = $admin_fee;
        $total_amount = floatval($data['monthly_data']['total_paid']);
        $admin_fee = floatval($data['monthly_data']['admin_fee']);
        $refund_amount = $total_amount - $admin_fee;
        $total_amount = $total_amount - $added_admin_fee;
        $this->monthly_payment_model->do_cancel($plan_id, $added_admin_fee);
      }

      if ($total_amount > 0) {
        $this->load->model('payment_model');
        $dt = array();
        $dt['plan_id'] = $plan_id;
        $dt['currency'] = $product['currency'];
        $dt['pay_mothed'] = 'Cheque';
        $dt['added'] = date('c');
        $dt['ispaid'] = 0;
        // $dt['note'] = "Cancel at " . $dt['added'] . " amount: " . $refund_amount . " admin fee: " . ($admin_fee + $added_admin_fee);
        $dt['note'] = "Cancel at " . $dt['added'] . " amount: " . ($refund_amount + $admin_fee + $added_admin_fee);

        $commission_rate = $this->product_model->get_commission_rate($plan['product_short'], $plan['user_id']);
        if ((($plan['product_short'] == 'TOP') || ($plan['product_short'] == 'TOPN')) && ($plan['totalyears'] > 60)) {
          if ($commission_rate > 15) {
            $commission_rate -= 15;
          } else {
            $commission_rate = 0;
          }
        }

        if ($plan['product_short'] == 'TOP') {
          $commission_amount = ($refund_amount - ($plan['tax'] * $refund_amount / $plan['premium'])) * $commission_rate / 100.0;
        } else {
          $commission_amount = $refund_amount * $commission_rate / 100.0;
        }

        $dt['amount'] = $total_amount * (-1);
        $dt['admin_fee'] = $added_admin_fee - $admin_fee;
        $dt['rate'] = 100;
        $dt['pay_type'] = 'cancel';
        $dt['premium_payment_id'] = 0;
        $payment_id = $this->payment_model->add($dt);
        $para = array(
          'plan_id' => $plan_id,
          'customer_id' => $plan['customer_id'],
          'payment_id' => $payment_id,
          'message' => $this->payment_model->logstr,
          'systemlog' => $this->payment_model->sqlstr
        );
        $this->log_model->activity('payment', $para);

        $dt['pay_type'] = 'cancel_commission';
        $dt['rate'] = $commission_rate;
        $dt['amount'] = $commission_amount * (-1);
        $dt['admin_fee'] = 0;
        $dt['premium_payment_id'] = $payment_id;
        $commission_payment_id = $this->payment_model->add($dt);
        $para = array(
          'plan_id' => $plan_id,
          'customer_id' => $plan['customer_id'],
          'payment_id' => $commission_payment_id,
          'message' => $this->payment_model->logstr,
          'systemlog' => $this->payment_model->sqlstr
        );
        $this->log_model->activity('commission', $para);

        // $dt['pay_type'] = 'cancel_up_commission';
        // $dt['rate'] = $up_commission_rate;
        // $dt['amount'] = $up_commission_amount * (-1);
        // $dt['premium_payment_id'] = $payment_id;
        // $up_commission_payment_id = $this->payment_model->add($dt);
        // $para = array(
        // 	'plan_id' => $plan_id,
        // 	'customer_id' => $plan['customer_id'],
        // 	'payment_id' => $up_commission_payment_id,
        // 	'message' => $this->payment_model->logstr,
        // 	'systemlog' => $this->payment_model->sqlstr
        // );
        // $this->log_model->activity('up_commission', $para);

        $history_id = 0;
        if (($history = $this->plan_history_model->get_plan_history_by_plan_id($plan_id)) && ($history["actualrate"] > 0)) {
          $history_id = $history["plan_history_id"];
        } else {
          // Add missing first record.
          if ($plan['status_id'] > 1) {
            $history_id = $this->plan_history_model->add($plan_id, $plan['status_id']);
          }
        }

        $exnote = $this->input->post('reason_input');
        if (empty($exnote)) {
          $exnote = $this->input->post('reason');
        }
        $note = "Reason: " . $exnote . ", cancel at " . $dt['added'] . " amount: " . $refund_amount . " admin fee: " . ($admin_fee + $added_admin_fee) . "; " . $plan['note'];
        $para = array('status_id' => 5, 'payment_id' => $payment_id, 'commission_payment_id' => $commission_payment_id, 'note' => $note);  // Change status to cancel
        $this->plan_model->update($plan_id, $para);
        if ($id = $this->plan_history_model->add_remove($history_id)) {
          $this->plan_history_model->update($id, array("payment_id" => $payment_id, "status_id" => Plan_model::CANCEL, "note" => "Canceled Recode"));
        }
        $para = array(
          'plan_id' => $plan_id,
          'customer_id' => $plan['customer_id'],
          'payment_id' => $payment_id,
          'message' => $this->plan_model->logstr,
          'systemlog' => $this->plan_model->sqlstr
        );
        $this->log_model->activity('plan', $para);

        if ((($plan['product_short'] == 'OPL') || ($plan['product_short'] == 'JFVTC') || ($plan['product_short'] == 'JFR')) && ($plan['sum_insured'] >= 100000) && ($plan['totaldays'] >= 365)) {
          // No more super visa, change payment data to today
          $this->payment_model->adjust_commission_added_date($plan_id, $dt['added'], FALSE);
          $para = array(
            'plan_id' => $plan_id,
            'customer_id' => $plan['customer_id'],
            'payment_id' => $plan['commission_payment_id'],
            'message' => $this->payment_model->logstr,
            'systemlog' => $this->payment_model->sqlstr
          );
          $this->log_model->activity('plan', $para);
        }

        redirect('plan/detail/' . $plan_id);
      } else {
        $data['error_message'] = 'Invalid refund amount';
      }
    }

    $claims = $this->plan_model->verify_policy($plan['policy']);
    $data['claims'] = (!empty($claims) && ($claims['status'] == 'OK')) ? $claims['claims'] : '';

    $data['action_url'] = base_url('plan/cancel');
    $data['plan_id'] = $plan['plan_id'];
    $data['url_back_to_policy'] = base_url('plan/');
    $data['title_txt'] = 'Policy';
    $data['top_menu'] = $this->menu_model->load_top_menu();
    $data['menu'] = $this->menu_model->load_meun();
    $data['csrf'] = array(
      'name' => $this->security->get_csrf_token_name(),
      'value' => $this->security->get_csrf_hash()
    );
    $this->load->model('html_model');
    $data['html_model'] = $this->html_model;

    $this->load->common('plan/cancel_input', $data);
  }

  /**
   * Refund Letter
   * 
   * @param integer $plan_id
   */
  public function refund_amount($plan_id)
  {
    $beuser = $this->func_model->verify_login(TRUE);
    $this->load->model('plan_model');
    $this->load->model('product_model');
    $plan = $this->plan_model->get_plan_by_id($plan_id);

    //print_r($plan);die('==');
    $data['total_premium'] = $plan['premium'];
    $data['status'] = 'OK';
    $data['refund_days'] = $this->product_model->getDays($plan['effective_date'], $this->input->get('refund_date'));
    if ($plan['product_short'] == 'TOPN') {
      $this->load->model('topn_model');
      $data['refund_amount'] = $this->top3_model->refund_amount($plan, $data['refund_days']);
    } else if ($plan['product_short'] == 'TOP') {
      if ($plan_id > Product_model::PLANIDCHG2025_1) {
        $this->load->model('top3_model');
        $data['refund_amount'] = $this->top3_model->refund_amount($plan, $data['refund_days']);
      } else if ($plan_id > Product_model::PLANIDCHG2024_1) {
        $this->load->model('top2_model');
        $data['refund_amount'] = $this->top2_model->refund_amount($plan, $data['refund_days']);
      } else {
        $this->load->model('top_model');
        $data['refund_amount'] = $this->top_model->refund_amount($plan, $data['refund_days']);
      }
    } else {
      $data['refund_amount'] = $this->plan_model->refund_amount($plan_id, $this->input->get('refund_date'));
    }
    $data['used_amount'] = $plan['premium'] - $data['refund_amount'];
    header('Content-Type: application/json');
    echo json_encode($data);
  }

  /**
   * Refund Letter
   * 
   * @param integer $plan_id
   */
  public function refund($plan_id = 0)
  {
    $beuser = $this->func_model->verify_login(TRUE);
    $this->load->model('plan_model');
    $this->load->model('plan_history_model');

    if (empty($plan_id)) {
      $plan_id = $this->input->post('plan_id');
    }
    if (empty($plan_id)) {
      redirect('user/login');
    }
    $plan = $this->plan_model->get_plan_by_id($plan_id);
    if (empty($plan)) {
      redirect('user/login');
    }
    if (($plan['status_id'] != Plan_model::SOLD) && ($plan['status_id'] != Plan_model::PAID)) {
      redirect('plan/detail/' . $plan_id);
    }
    $this->load->model('product_model');
    $this->load->model('monthly_payment_model');
    $product = $this->product_model->get_product($plan['product_short']);

    $user = $beuser;
    $data['beuser'] = $beuser;
    $data['plan'] = $plan;
    if (!empty($plan["monthlypay"])) {
      if ($mp = $this->monthly_payment_model->get_monthlypay_data($plan_id)) {
        $data['monthly_data'] = $mp;
        $data['monthly_record'] = $this->monthly_payment_model->get_by_plan_id($plan_id);
      }
    }
    if ($this->input->post()) {
      $refund_date = $this->input->post('refund_date');
      $refund_amount = floatval($this->input->post('refund_amount'));
      $admin_fee = floatval($this->input->post('admin_fee'));
      $total_amount = floatval($this->input->post('total_refund'));
      $added_admin_fee = 0;
      $data["error_message"] = "";
      $totaldays = $plan["totaldays"];
      if (!empty($plan["monthlypay"])) {
        // ["refund_amount" => $refund_amount, "charged_amount" => $md["paid_premium"], "admin_fee" => $md["admin_fee"], "paid_month" => $paid_month, "used_month" => $used_month, 'totaldays' => $totaldays];
        $added_admin_fee = $admin_fee;
        $paid_months = round($data['monthly_data']['paid_premium'] / $data['monthly_data']['monthly_pay']);
        $rRc = $this->monthly_payment_model->do_refund($plan_id, $refund_date, $plan["effective_date"], $added_admin_fee, $paid_months);
        if (is_array($rRc)) {
          $total_amount = $rRc["charged_amount"];
          $refund_amount = $rRc["refund_amount"];
          $admin_fee = 0;
          $totaldays = $rRc["totaldays"];
        } else {
          $data["error_message"] = $rRc;
        }
      }
      if (empty($data["error_message"])) {
        if ($total_amount > 0) {
          $this->load->model('payment_model');
          $dt = array();
          $dt['plan_id'] = $plan_id;
          $dt['amount'] = $total_amount * (-1);
          $dt['admin_fee'] = floatval($admin_fee) * (-1);
          $dt['pay_type'] = 'refund';
          $dt['currency'] = $product['currency'];
          $dt['pay_mothed'] = 'Cheque';
          $dt['added'] = date('c');
          $dt['ispaid'] = 0;
          $dt['note'] = "Refund at " . $dt['added'] . " amount: " . $refund_amount . " admin fee: " . $admin_fee;

          $commission_rate = $this->product_model->get_commission_rate($plan['product_short'], $plan['user_id']);
          if ((($plan['product_short'] == 'TOP') || ($plan['product_short'] == 'TOPN')) && ($plan['totalyears'] > 60)) {
            if ($commission_rate > 15) {
              $commission_rate -= 15;
            } else {
              $commission_rate = 0;
            }
          }
          if ($plan['product_short'] == 'TOP') {
            $commission_amount = ($refund_amount - ($plan['tax'] * $refund_amount / $plan['premium'])) * $commission_rate / 100.0;
          } else {
            $commission_amount = $refund_amount * $commission_rate / 100.0;
          }
          // $up_commission_rate = $this->product_model->get_up_commission_rate($plan['product_short']);
          // $up_commission_amount = $refund_amount * $up_commission_rate / 100.0;

          $dt['amount'] = $total_amount * (-1);
          $dt['rate'] = 100;
          $dt['pay_type'] = 'refund';
          $dt['premium_payment_id'] = 0;
          $payment_id = $this->payment_model->add($dt);
          $para = array(
            'plan_id' => $plan_id,
            'customer_id' => $plan['customer_id'],
            'payment_id' => $payment_id,
            'message' => $this->payment_model->logstr,
            'systemlog' => $this->payment_model->sqlstr
          );
          $this->log_model->activity('payment', $para);
          if (!empty($plan["monthlypay"])) {
            // This is monthly plan special requirement, refund all and charge again
            $dt['amount'] = $total_amount - $refund_amount;
            $dt['admin_fee'] = $added_admin_fee;
            $dt['pay_type'] = 'premium';
            $premium_payment_id = $this->payment_model->add($dt, $user);
            $para = array(
              'plan_id' => $plan_id,
              'customer_id' => $plan['customer_id'],
              'payment_id' => $premium_payment_id,
              'message' => $this->payment_model->logstr,
              'systemlog' => $this->payment_model->sqlstr
            );
            $this->log_model->activity('payment', $para, $user);
            $pdt = ['premium_payment_id' => $premium_payment_id];
            $this->payment_model->update($payment_id, $pdt);
          }

          $dt['pay_type'] = 'refund_commission';
          $dt['rate'] = $commission_rate;
          $dt['amount'] = $commission_amount * (-1);
          $dt['admin_fee'] = 0;
          $dt['premium_payment_id'] = $payment_id;
          $commission_payment_id = $this->payment_model->add($dt);
          $para = array(
            'plan_id' => $plan_id,
            'customer_id' => $plan['customer_id'],
            'payment_id' => $commission_payment_id,
            'message' => $this->payment_model->logstr,
            'systemlog' => $this->payment_model->sqlstr
          );
          $this->log_model->activity('commission', $para);

          // $dt['pay_type'] = 'refund_up_commission';
          // $dt['rate'] = $up_commission_rate;
          // $dt['amount'] = $up_commission_amount * (-1);
          // $dt['premium_payment_id'] = $payment_id;
          // $up_commission_payment_id = $this->payment_model->add($dt);
          // $para = array(
          // 	'plan_id' => $plan_id,
          // 	'customer_id' => $plan['customer_id'],
          // 	'payment_id' => $up_commission_payment_id,
          // 	'message' => $this->payment_model->logstr,
          // 	'systemlog' => $this->payment_model->sqlstr
          // );
          // $this->log_model->activity('up_commission', $para);
        }

        // Add history
        $history_id = 0;
        if (($history = $this->plan_history_model->get_plan_history_by_plan_id($plan_id)) && ($history["actualrate"] > 0)) {
          $history_id = $history["plan_history_id"];
        } else {
          // Add missing first record
          if ($plan['status_id'] > 1) {
            $history_id = $this->plan_history_model->add($plan_id, $plan['status_id']);
          }
        }
        if ($history_id) {
          $this->plan_history_model->add_remove($history_id);
        }

        $note = "Refund at " . $dt['added'] . " amount: " . $refund_amount . " admin fee: " . ($admin_fee + $added_admin_fee) . "; " . $plan['note'];
        $para = array('status_id' => Plan_model::REFUND, 'payment_id' => $payment_id, 'commission_payment_id' => $commission_payment_id, 'refund_date' => $refund_date, 'note' => $note);  // Change status to refund
        $this->plan_model->update($plan_id, $para);
        $para = array(
          'plan_id' => $plan_id,
          'customer_id' => $plan['customer_id'],
          'payment_id' => $payment_id,
          'message' => $this->plan_model->logstr,
					'systemlog' => "By APP:".$this->plan_model->sqlstr
        );
        $this->log_model->activity('plan', $para, $user);
        if ($id = $this->plan_history_model->add($plan_id, Plan_model::REFUND)) {
          if (!empty($plan["monthlypay"])) {
            $this->plan_history_model->update($id, array("payment_id" => $payment_id, "premium" => ($total_amount - $added_admin_fee - $refund_amount), "expiry_date" => $refund_date, "totaldays" => $totaldays, "note" => "Refunded Recode"));
          } else {
            $this->plan_history_model->update($id, array("payment_id" => $payment_id, "premium" => ($plan["premium"] - $refund_amount), "expiry_date" => $refund_date, "note" => "Refunded Recode"));
          }
        }

        $para = array(
          'plan_id' => $plan_id,
          'customer_id' => $plan['customer_id'],
          'payment_id' => $payment_id,
          'message' => $this->plan_model->logstr,
          'systemlog' => $this->plan_model->sqlstr
        );
        $this->log_model->activity('plan', $para);
        redirect('plan/detail/' . $plan_id);
      }
    }
    $data['action_url'] = base_url('plan/refund');
    $data['refund_amount_url'] = base_url('plan/refund_amount') . "/" . $plan['plan_id'];
    $data['plan_id'] = $plan['plan_id'];
    $claims = $this->plan_model->verify_policy($plan['policy']);
    $data['claims'] = (!empty($claims) && ($claims['status'] == 'OK')) ? $claims['claims'] : '';
    $data['adminfee'] = 40;
    $data['refund_enable'] = 1;
    if ($plan['product_short'] == 'TOP') {
      $data['adminfee'] = 25;
      $data['top_refund_notes'] = "Only Single Medical Plan can do refund.";
      if ($plan['package'] != 'single_medical_plan') {
        $data['top_refund_notes'] .= " This plan can't be refunded.";
        $data['refund_enable'] = 0;
      }
    }
    // if ($plan['product_short'] == 'JFC') $data['adminfee'] = 25; 
    $data['url_back_to_policy'] = base_url('plan/');

    $data['title_txt'] = 'Policy';
    $data['top_menu'] = $this->menu_model->load_top_menu();
    $data['menu'] = $this->menu_model->load_meun();
    $data['csrf'] = array(
      'name' => $this->security->get_csrf_token_name(),
      'value' => $this->security->get_csrf_hash()
    );
    $this->load->model('html_model');
    $data['html_model'] = $this->html_model;

    $this->load->common('plan/refund_input', $data);
  }

  public function terminate($plan_id = 0)
  {
    $beuser = $this->func_model->verify_login(TRUE);
    $this->load->model('plan_model');
    $this->load->model('plan_history_model');
    $this->load->model('customer_model');

    if (empty($plan_id)) {
      $plan_id = $this->input->post('plan_id');
    }
    if (empty($plan_id)) {
      redirect('user/login');
    }
    $plan = $this->plan_model->get_plan_by_id($plan_id);
    if (empty($plan)) {
      redirect('user/login');
    }
    if (($plan['status_id'] != Plan_model::SOLD) && ($plan['status_id'] != Plan_model::PAID)) {
      redirect('plan/detail/' . $plan_id);
    }
    $this->load->model('product_model');
    $this->load->model('monthly_payment_model');
    $product = $this->product_model->get_product($plan['product_short']);

    $user = $beuser;
    $data['beuser'] = $beuser;
    $data['plan'] = $plan;
    if (empty($plan["monthlypay"])) {
      redirect('plan/detail/' . $plan_id);
    }
    if ($mp = $this->monthly_payment_model->get_monthlypay_data($plan_id)) {
      $data['monthly_data'] = $mp;
      $data['monthly_record'] = $this->monthly_payment_model->get_by_plan_id($plan_id);
    }
    if ($this->input->post()) {
      $refund_date = $this->input->post('refund_date');
      $rRc = $this->monthly_payment_model->do_terminate($plan_id, $refund_date, $plan["effective_date"], $plan["expiry_date"]);
      $premium = $rRc["charged_amount"];
      $refund_amount = $rRc["refund_amount"];
      $admin_fee = 0;
      $total_amount = $premium;
      $new_expiry_date = $rRc["expiry_date"];
      $totaldays = $rRc["totaldays"];

      $this->load->model('payment_model');
      $dt = array();
      $dt['plan_id'] = $plan_id;
      $dt['amount'] = $total_amount * (-1);
      $dt['admin_fee'] = 0;
      $dt['pay_type'] = 'refund';
      $dt['currency'] = $product['currency'];
      $dt['pay_mothed'] = 'Cheque';
      $dt['added'] = date('c');
      $dt['ispaid'] = 0;
      $dt['note'] = "Terminated at " . $dt['added'] . " amount: " . $refund_amount . " admin fee: " . $admin_fee;

      $commission_rate = $this->product_model->get_commission_rate($plan['product_short'], $plan['user_id']);
      if (($plan['product_short'] == 'TOP') && ($plan['totalyears'] > 60)) {
        if ($commission_rate > 15) {
          $commission_rate -= 15;
        } else {
          $commission_rate = 0;
        }
      }
      if ($plan['product_short'] == 'TOP') {
        $commission_amount = ($refund_amount - ($plan['tax'] * $refund_amount / $plan['premium'])) * $commission_rate / 100.0;
      } else {
        $commission_amount = $refund_amount * $commission_rate / 100.0;
      }

      $dt['rate'] = 100;
      $dt['pay_type'] = 'refund';
      $dt['premium_payment_id'] = 0;
      $payment_id = $this->payment_model->add($dt);
      $para = array(
        'plan_id' => $plan_id,
        'customer_id' => $plan['customer_id'],
        'payment_id' => $payment_id,
        'message' => $this->payment_model->logstr,
        'systemlog' => $this->payment_model->sqlstr
      );
      $this->log_model->activity('payment', $para);

      // This is monthly plan special requirement, refund all and charge again
      $dt['amount'] = $total_amount;
      $dt['admin_fee'] = 0;
      $dt['pay_type'] = 'premium';
      $premium_payment_id = $this->payment_model->add($dt, $user);
      $para = array(
        'plan_id' => $plan_id,
        'customer_id' => $plan['customer_id'],
        'payment_id' => $premium_payment_id,
        'message' => $this->payment_model->logstr,
        'systemlog' => $this->payment_model->sqlstr
      );
      $this->log_model->activity('payment', $para, $user);

      $dt['pay_type'] = 'refund_commission';
      $dt['rate'] = $commission_rate;
      $dt['amount'] = $commission_amount * (-1);
      $dt['premium_payment_id'] = $payment_id;
      $commission_payment_id = $this->payment_model->add($dt);
      $para = array(
        'plan_id' => $plan_id,
        'customer_id' => $plan['customer_id'],
        'payment_id' => $commission_payment_id,
        'message' => $this->payment_model->logstr,
        'systemlog' => $this->payment_model->sqlstr
      );
      $this->log_model->activity('commission', $para);

      // Add history
      $history_id = 0;
      if (($history = $this->plan_history_model->get_plan_history_by_plan_id($plan_id)) && ($history["actualrate"] > 0)) {
        $history_id = $history["plan_history_id"];
      } else {
        // Add missing first record
        if ($plan['status_id'] > 1) {
          $history_id = $this->plan_history_model->add($plan_id, $plan['status_id']);
        }
      }
      if ($history_id) {
        $this->plan_history_model->add_remove($history_id);
      }

      $note = "Terminate at " . $dt['added'] . "; " . " admin fee: " . $admin_fee . "; " . $plan['note'];
      $para = array('status_id' => Plan_model::REFUND, 'payment_id' => $payment_id, 'commission_payment_id' => $commission_payment_id, 'totaldays' => $totaldays, 'expiry_date' => $new_expiry_date, 'refund_date' => $refund_date, 'note' => $note);  // Change status to refund
      $this->plan_model->update($plan_id, $para);
      if ($id = $this->plan_history_model->add($plan_id, Plan_model::REFUND)) {
        $this->plan_history_model->update($id, array("payment_id" => $payment_id, "premium" => ($total_amount - $admin_fee - $refund_amount), "expiry_date" => $new_expiry_date, 'refund_date' => $refund_date, "note" => "Terminate Recode"));
      }

      $para = array(
        'plan_id' => $plan_id,
        'customer_id' => $plan['customer_id'],
        'payment_id' => $payment_id,
        'message' => $this->plan_model->logstr,
        'systemlog' => $this->plan_model->sqlstr
      );
      $this->log_model->activity('plan', $para);

      $plan = $this->plan_model->get_plan_by_id($plan_id);
      if ($customer = $this->customer_model->get_customer_by_id($plan['customer_id'])) {
        $this->load->model('mymail_model');
        if (filter_var($plan["contact_email"], FILTER_VALIDATE_EMAIL)) {
          $edata = array(
            "plan" => $plan,
            "customer" => $customer,
          );
          $body = $this->load->view('mail/terminate_customer', $edata, TRUE);
          $this->mymail_model->send_mymail($plan['contact_email'], 'Urgent Notice: Termination of Your Insurance Policy Due to Nonpayment​', $body, array(), 'JF Insurance', 'text');
          if ($agent = $this->user_model->get_user_by_id($plan['user_id'])) {
            if (filter_var($agent["email"], FILTER_VALIDATE_EMAIL)) {
              $edata["agent"] = $agent;
							$body = $this->load->view('mail/terminate_agent',$edata, TRUE);
              $this->mymail_model->send_mymail($plan['contact_email'], 'Urgent Notice: Termination of Client’s Insurance Policy Due to Nonpayment', $body, array(), 'JF Insurance', 'text');
            }
          }
        }
      }
      redirect('plan/detail/' . $plan_id);
    }
    $data['action_url'] = base_url('plan/terminate') . "/" . $plan['plan_id'];
    $data['refund_amount_url'] = base_url('plan/refund_amount') . "/" . $plan['plan_id'];
    $data['plan_id'] = $plan['plan_id'];
    $claims = $this->plan_model->verify_policy($plan['policy']);
    $data['claims'] = (!empty($claims) && ($claims['status'] == 'OK')) ? $claims['claims'] : '';
    $data['adminfee'] = $this->monthly_payment_model->admin_fee;
    $data['refund_enable'] = 1;
    if ($plan['product_short'] == 'TOP') {
      $data['adminfee'] = 25;
      $data['top_refund_notes'] = "Only Single Medical Plan can do refund.";
      if ($plan['package'] != 'single_medical_plan') {
        $data['top_refund_notes'] .= " This plan can't be refunded.";
        $data['refund_enable'] = 0;
      }
    }
    // if ($plan['product_short'] == 'JFC') $data['adminfee'] = 25; 
    $data['url_back_to_policy'] = base_url('plan/edit') . "/" . $plan['plan_id'];

    $data['title_txt'] = 'Policy';
    $data['top_menu'] = $this->menu_model->load_top_menu();
    $data['menu'] = $this->menu_model->load_meun();
    $data['csrf'] = array(
      'name' => $this->security->get_csrf_token_name(),
      'value' => $this->security->get_csrf_hash()
    );
    $this->load->model('html_model');
    $data['html_model'] = $this->html_model;

    $this->load->common('plan/terminate_input', $data);
  }

  /**
   * Cancel Letter
   * 
   * @param integer $plan_id
   */
  public function cancelprint($plan_id = 0)
  {
    $beuser = $this->func_model->verify_login(TRUE);
    $this->load->model('plan_model');
    if (empty($plan_id)) {
      $plan_id = $this->input->post('plan_id');
    }
    if (empty($plan_id)) {
      redirect('user/login');
    }
    $plan = $this->plan_model->get_plan_by_id($plan_id);
    if (empty($plan) && ($plan['status'] != 5)) {
      redirect('plan');
    }
    $this->load->model('product_model');
    $this->load->model('payment_model');
    $this->load->model('monthly_payment_model');
    $product = $this->product_model->get_product($plan['product_short']);
    $payment = $this->payment_model->get_payment_by_id($plan['payment_id'], $plan['apply_date']);

    $data['beuser'] = $beuser;
    $data['plan'] = $plan;

    $total_amount = (float)$payment['amount'] * (-1);
    $admin_fee = (float)$payment['admin_fee'];
    $refund_amount = $total_amount + $admin_fee;

    if (!empty($plan["monthlypay"])) {
      if ($mp = $this->monthly_payment_model->get_monthlypay_data($plan_id)) {
        $data['monthly_data'] = $mp;
        $data['monthly_record'] = $this->monthly_payment_model->get_by_plan_id($plan_id);
        $admin_fee += $mp["admin_fee"];
      }
    }

    $this->load->model('status_model');
    $data['status_list'] = $this->status_model->status_list();
    $data['refund_amount'] = $refund_amount;
    $data['admin_fee'] = $admin_fee;
    $data['total_amount'] = $total_amount;

    $this->load->model('customer_model');
    $this->load->model('html_model');
    $data['customer'] = $this->customer_model->get_customer_by_id($data['plan']['customer_id']);
    $data['customers'] = $this->customer_model->get_customer_by_parent_id($data['plan']['customer_id']);
    $data['html_model'] = $this->html_model;
    if ($data['plan']['product_short'] == 'OPL') {
      $data['insurable_options'] = $this->load->view('plan/detail_opl', $data, TRUE);
    } else if (($data['plan']['product_short'] == 'JFVTC') || ($data['plan']['product_short'] == 'JFR')) {
      $data['insurable_options'] = $this->load->view('plan/detail_opl', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JUS') {
      $data['insurable_options'] = $this->load->view('plan/detail_jus', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'NUS') {
      $data['insurable_options'] = $this->load->view('plan/detail_jus', $data, TRUE);
    } else if (($data['plan']['product_short'] == 'JFS') || ($data['plan']['product_short'] == 'JFE') || ($data['plan']['product_short'] == 'BHS')) {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if (($data['plan']['product_short'] == 'JES') || ($data['plan']['product_short'] == 'JFPL') || ($data['plan']['product_short'] == 'JFSL') || ($data['plan']['product_short'] == 'JFGD') || ($data['plan']['product_short'] == 'TCS') || ($data['plan']['product_short'] == 'JFOS')) {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JESP') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JFC') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JFP') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'TOPN') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'TOP') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else {
      $data['insurable_options'] = $this->load->view('plan/detail_other', $data, TRUE);
    }

    $data['insure_co'] = 'Allianz Travel Insurance Coordinators Ltd';
    if (($plan['product_short'] == 'JFR') || ($plan['product_short'] == 'JES') || ($plan['product_short'] == 'JESP') || ($plan['product_short'] == 'JFS') || ($plan['product_short'] == 'JFE') || ($plan['product_short'] == 'BHS')) {
      $data['insure_co'] = "Berkley Canada";
    } else if ($plan['product_short'] == 'JFVTC') {
      $data['insure_co'] = "Old Republic";
    }
    $data['style'] = $this->load->view('common/pdf_style', $data, TRUE);
    if (($data['plan']['product_short'] == 'TOP') || ($data['plan']['product_short'] == 'TOPN')) {
      $html = $this->load->view('plan/top/cancel', $data, TRUE);
    } else {
      $html = $this->load->view('plan/cancel', $data, TRUE);
    }
    $mpdf = new mPDF('c');
    $mpdf->writeHTML($html);
    $mpdf->Output("policy_cancel.pdf", "I");
  }

  /**
   * Refund Letter
   * 
   * @param integer $plan_id
   */
  public function refundprint($plan_id = 0)
  {
    $beuser = $this->func_model->verify_login(TRUE);
    $this->load->model('plan_model');
    if (empty($plan_id)) {
      $plan_id = $this->input->post('plan_id');
    }
    if (empty($plan_id)) {
      redirect('user/login');
    }
    $plan = $this->plan_model->get_plan_by_id($plan_id);
    if (empty($plan)) {
      redirect('user/login');
    }
    $this->load->model('product_model');
    $this->load->model('payment_model');
    $product = $this->product_model->get_product($plan['product_short']);
    $payment = $this->payment_model->get_payment_by_id($plan['payment_id'], $plan['apply_date']);

    $data['beuser'] = $beuser;
    $data['plan'] = $plan;
    $data['refundprint_url'] = base_url("plan/refundprint") . "/" . $plan_id;

    $total_amount = floatval($payment['amount'] * (-1));
    if ($plan["monthlypay"]) {
      $this->load->model('monthly_payment_model');
      $monthly_data = $this->monthly_payment_model->get_monthlypay_data($plan_id);
      if (empty($monthly_data) || empty($monthly_data["refund_record"])) {
        redirect('user/login');
      }
      $data['monthly_data'] = $monthly_data;
			$total_amount = -$monthly_data["refund_record"]["refund_amount"];	// Total Refund amount (must be -)
      $admin_fee = $monthly_data["admin_fee"];
      $refund_amount = $monthly_data["refund_record"]["refund_amount"];
      $used_premium = $monthly_data["premium"] - $monthly_data["refund_record"]["refund_amount"];
    } else {
      $admin_fee = floatval($payment['admin_fee']);
      if ($total_amount < 0) {
        $total_amount *= -1;
      }
      if ($admin_fee < 0) {
        $admin_fee *= -1;
      }
      $refund_amount = $total_amount + $admin_fee;
      $used_premium = $plan['premium'] - $refund_amount;
    }

    $this->load->model('status_model');
    $data['status_list'] = $this->status_model->status_list();
    $data['refund_amount'] = $refund_amount;
    $data['admin_fee'] = $admin_fee;
    $data['total_amount'] = $total_amount;
    $data['used_premium'] = $used_premium;

    $this->load->model('customer_model');
    $this->load->model('html_model');
    $data['customer'] = $this->customer_model->get_customer_by_id($data['plan']['customer_id']);
    $data['customers'] = $this->customer_model->get_customer_by_parent_id($data['plan']['customer_id']);
    $data['html_model'] = $this->html_model;
    if ($data['plan']['product_short'] == 'OPL') {
      $data['insurable_options'] = $this->load->view('plan/detail_opl', $data, TRUE);
    } else if (($data['plan']['product_short'] == 'JFVTC') || ($data['plan']['product_short'] == 'JFR')) {
      $data['insurable_options'] = $this->load->view('plan/detail_opl', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JUS') {
      $data['insurable_options'] = $this->load->view('plan/detail_jus', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'NUS') {
      $data['insurable_options'] = $this->load->view('plan/detail_jus', $data, TRUE);
    } else if (($data['plan']['product_short'] == 'JFS') || ($data['plan']['product_short'] == 'JFE') || ($data['plan']['product_short'] == 'BHS')) {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if (($data['plan']['product_short'] == 'JES') || ($data['plan']['product_short'] == 'JFPL') || ($data['plan']['product_short'] == 'JFSL') || ($data['plan']['product_short'] == 'JFGD') || ($data['plan']['product_short'] == 'TCS') || ($data['plan']['product_short'] == 'JFOS')) {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JESP') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JFC') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JFP') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'TOPN') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'TOP') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else {
      $data['insurable_options'] = $this->load->view('plan/detail_other', $data, TRUE);
    }

    //print_r($this->input->post());die('====');

    if ($this->input->post('customer_full_name') || ($data['plan']['product_short'] == 'TOP') || ($data['plan']['product_short'] == 'TOPN')) {
      $data['insure_co'] = 'Allianz Travel Insurance Coordinators Ltd';
      if (($plan['product_short'] == 'JFR') || ($plan['product_short'] == 'JES') || ($plan['product_short'] == 'JFPL') || ($plan['product_short'] == 'JESP') || ($plan['product_short'] == 'JFS') || ($plan['product_short'] == 'JFE') || ($plan['product_short'] == 'BHS')) {
        $data['insure_co'] = "Berkley Canada";
      } else if (($plan['product_short'] == 'JFVTC') || ($data['plan']['product_short'] == 'JFSL') || ($data['plan']['product_short'] == 'JFGD') || ($data['plan']['product_short'] == 'TCS') || ($data['plan']['product_short'] == 'JFOS')) {
        $data['insure_co'] = "Old Republic";
      }
      $data['customer_full_name'] = $this->input->post('customer_full_name');
      $data['full_address'] = $this->input->post('full_address');
      $data['city'] = $this->input->post('city');
      $data['province2'] = $this->input->post('province2');
      $data['postcode'] = $this->input->post('postcode');
      $data['style'] = $this->load->view('common/pdf_style', $data, TRUE);
      if (($data['plan']['product_short'] == 'TOP') || ($data['plan']['product_short'] == 'TOPN')) {
        $html = $this->load->view('plan/top/cancel', $data, TRUE);      // Refund use same template as cancel as requested
        // $html = $this->load->view('plan/top/refund', $data, TRUE);
      } else {
        if ($plan["monthlypay"] && !empty($data['monthly_data']["refund_record"]) && !empty($data['monthly_data']["refund_record"]["action"])) { // only terminated plan has action
          $html = $this->load->view('plan/terminate_pdf', $data, TRUE);
        } else {
          $html = $this->load->view('plan/refund', $data, TRUE);
        }
      }
      $mpdf = new mPDF('c');
      $mpdf->writeHTML($html);
      $mpdf->Output("policy_refund.pdf", "I");
    } else {
      $data['customer_full_name'] = $data['customer']['firstname'] . " " . $data['customer']['lastname'];
      $data['full_address'] = empty($plan['suite_number']) ? '' : "Suite " . $plan['suite_number'] . " ";
      $data['full_address'] .= $plan['street_number'] . ' ' . $plan['street_name'];
      $data['city'] = $plan['city'];
      $data['province2'] = $plan['province2'];
      $data['postcode'] = $plan['postcode'];
      $this->load->view('plan/refund_addr', $data);
    }
  }

  /**
   * Print Travel Card
   * 
   * @param integer $plan_id
   */
	public function card($plan_id, $returnfile=false)
  {
    $beuser = $this->func_model->verify_login(TRUE);
    $this->load->model('plan_model');
    $this->load->model('product_model');
    $plan = $this->plan_model->get_plan_by_id($plan_id);
    if (empty($plan)) {
      redirect(base_url('user/login'));
      return;
    }
    $data = array('plan' => $plan);
    $this->load->model('customer_model');
    $this->load->model('html_model');
    $data['customer'] = $this->customer_model->get_customer_by_id($data['plan']['customer_id']);
    $data['customers'] = $this->customer_model->get_customer_by_parent_id($data['plan']['customer_id']);
    $data['html_model'] = $this->html_model;
    if ($data['plan']['product_short'] == 'OPL') {
      $data['insurable_options'] = $this->load->view('plan/detail_opl', $data, TRUE);
    } else if (($data['plan']['product_short'] == 'JFVTC') || ($data['plan']['product_short'] == 'JFR')) {
      $data['insurable_options'] = $this->load->view('plan/detail_opl', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JUS') {
      $data['insurable_options'] = $this->load->view('plan/detail_jus', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'NUS') {
      $data['insurable_options'] = $this->load->view('plan/detail_jus', $data, TRUE);
    } else if (($data['plan']['product_short'] == 'JFS') || ($data['plan']['product_short'] == 'JFE') || ($data['plan']['product_short'] == 'BHS')) {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if (($data['plan']['product_short'] == 'JES') || ($data['plan']['product_short'] == 'JFPL') || ($data['plan']['product_short'] == 'JFSL') || ($data['plan']['product_short'] == 'JFGD') || ($data['plan']['product_short'] == 'TCS') || ($data['plan']['product_short'] == 'JFOS')) {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JESP') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JFC') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JFP') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if (($data['plan']['product_short'] == 'TOP') || ($data['plan']['product_short'] == 'TOPN')) {
      $data['insurable_options'] = $this->load->view('plan/top/card', $data, TRUE);
    } else {
      $data['insurable_options'] = $this->load->view('plan/detail_other', $data, TRUE);
    }

    $product = $this->product_model->get_product($plan['product_short']);
    $data['plan_full_name'] = $product ? $product['full_name'] : '';

    $mpdf = new mPDF('c');
    $data['title_txt'] = 'Card';
    $data['style'] = $this->load->view('common/pdf_style', $data, TRUE);
    $html = $this->load->view('plan/card', $data, TRUE);
    $mpdf->writeHTML($html);
    if ($returnfile) {
      $card_file = tempnam("/tmp", "Card");
      $mpdf->Output($card_file, 'F');
      return $card_file;
    } else {
      $mpdf->Output("policy_card.pdf", "I");
    }
  }

  /**
   * Print Receipt
   * 
   * @param integer $plan_id
   */
  public function receipt($plan_id)
  {
    $beuser = $this->func_model->verify_login(TRUE);
    $this->load->model('plan_model');
    $this->load->model('product_model');
    $plan = $this->plan_model->get_plan_by_id($plan_id);
    if (empty($plan)) {
      redirect(base_url('user/login'));
      return;
    }
    $data = array('plan' => $plan);
    $this->load->model('customer_model');
    $this->load->model('html_model');
    $data['customer'] = $this->customer_model->get_customer_by_id($data['plan']['customer_id']);
    $data['customers'] = $this->customer_model->get_customer_by_parent_id($data['plan']['customer_id']);
    $data['html_model'] = $this->html_model;
    if ($data['plan']['product_short'] == 'OPL') {
      $data['insurable_options'] = $this->load->view('plan/detail_opl', $data, TRUE);
    } else if (($data['plan']['product_short'] == 'JFVTC') || ($data['plan']['product_short'] == 'JFR')) {
      $data['insurable_options'] = $this->load->view('plan/detail_opl', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JUS') {
      $data['insurable_options'] = $this->load->view('plan/detail_jus', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'NUS') {
      $data['insurable_options'] = $this->load->view('plan/detail_jus', $data, TRUE);
    } else if (($data['plan']['product_short'] == 'JFS') || ($data['plan']['product_short'] == 'JFE') || ($data['plan']['product_short'] == 'BHS')) {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if (($data['plan']['product_short'] == 'JES') || ($data['plan']['product_short'] == 'JES')) {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JESP') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JFC') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if ($data['plan']['product_short'] == 'JFP') {
      $data['insurable_options'] = $this->load->view('plan/detail_jes', $data, TRUE);
    } else if (($data['plan']['product_short'] == 'TOP') || ($data['plan']['product_short'] == 'TOPN')) {
      $data['insurable_options'] = $this->load->view('plan/top/card', $data, TRUE);
    } else {
      $data['insurable_options'] = $this->load->view('plan/detail_other', $data, TRUE);
    }

    $this->load->model('payment_model');
    $data['payment'] = '';
    if ($plan['payment_id']) {
      $data['payment'] = $this->payment_model->get_payment_by_id($plan['payment_id'], $plan['apply_date']);
    }

    $product = $this->product_model->get_product($plan['product_short']);
    $data['plan_full_name'] = $product ? $product['full_name'] : '';
    $data['agent'] = $this->user_model->get_user_by_id($plan['user_id']);

    $mpdf = new mPDF('c');
    $data['title_txt'] = 'Receipt';
    $data['style'] = $this->load->view('common/pdf_style', $data, TRUE);
    $html = $this->load->view('plan/receipt', $data, TRUE);
    $mpdf->writeHTML($html);
    $mpdf->Output("receipt.pdf", "I");
  }

  public function Renewal($plan_id)
  {
    $beuser = $this->func_model->verify_login(TRUE);
    $this->load->model('plan_model');
    $plan = $this->plan_model->get_plan_by_id($plan_id);
    if ($plan) {
      unset($plan['plan_id']);
      // unset($plan['customer_id']);
      unset($plan['user_id']);
      unset($plan['status_id']);
      // unset($plan['policy']);
      // unset($plan['agree']);
      unset($plan['batch_number']);
      // unset($plan['spouse']);
      // unset($plan['student_id']);
      unset($plan['payment_id']);
      unset($plan['commission_payment_id']);
      // unset($plan['payinfo']);
      // unset($plan['note']);
      // unset($plan['premium']);
      // unset($plan['ip']);
      unset($plan['effective_date']);
      unset($plan['expiry_date']);
      unset($plan['totaldays']);
      unset($plan['premium']);
      unset($plan['note']);
      $plan['apply_date'] = date('Y-m-d');
    }
    $this->form($plan);
  }

  public function copy($plan_id)
  {
    $beuser = $this->func_model->verify_login(TRUE);
    $this->load->model('plan_model');
    $plan = $this->plan_model->get_plan_by_id($plan_id);
    if ($plan) {
      $customer_id = $plan['customer_id'];
      unset($plan['plan_id']);
      unset($plan['customer_id']);
      unset($plan['user_id']);
      unset($plan['status_id']);
      unset($plan['monthlypay']);
      unset($plan['policy']);
      unset($plan['agree']);
      unset($plan['batch_number']);
      unset($plan['spouse']);
      unset($plan['student_id']);
      unset($plan['payment_id']);
      unset($plan['commission_payment_id']);
      unset($plan['payinfo']);
      unset($plan['note']);
      unset($plan['premium']);
      unset($plan['ip']);
      unset($plan['agree']);
      $plan['apply_date'] = date('Y-m-d');
      if (($plan["product_short"] == "TOP") || ($plan["product_short"] == "TOPN")) {
        $plan['arrival_date'] = "";
        $plan['effective_date'] = "";
        $plan['expiry_date'] = "";
        $plan['totaldays'] = "";
        $plan['totalyears'] = "";
      }
      $this->load->model('customer_model');
      $customer = $this->customer_model->get_customer_by_id($customer_id);
      if ($customer) {
        // $plan["customer_id"] = $customer["customer_id"];
        $plan["gender"] = $customer["gender"];
        $plan["firstname"] = $customer["firstname"];
        $plan["lastname"] = $customer["lastname"];
        $plan["birthday"] = $customer["birthday"];
        $plan["relationship"] = $customer["relationship"];
      }
      $customers = $this->customer_model->get_customer_by_parent_id($customer_id);
      if ($customers) {
        for ($i = 0; $i <= sizeof($customers); $i++) {
          $idx = $i + 1;
          // $plan["customer_id"] = $customer["customer_id"];
          $plan["gender_" . $idx] = $customers[$i]["gender"];
          $plan["firstname_" . $idx] = $customers[$i]["firstname"];
          $plan["lastname_" . $idx] = $customers[$i]["lastname"];
          $plan["birthday_" . $idx] = $customers[$i]["birthday"];
          $plan["relationship_" . $idx] = $customers[$i]["relationship"];
        }
      }
    }
    $this->form($plan);
  }

  public function edit($plan_id = 0)
  {
    $this->load->model('plan_model');
    $plan = $this->plan_model->get_plan_by_id($plan_id);
    $this->form($plan);
  }
}
