<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// login
Route::get('/', function() {
	return view('auth.login');
});


Route::get('/home', function() {
	return view('home');
});

Route::get('/logout', function() {
	Auth::logout();
    // Session::flush();
	return view('auth.login');
});

Route::post('password/reset', 'ResetPasswordController@reset');

/*
------------------------------------------
***** Lift Management Routes Starts
------------------------------------------
*/ 

// CRUD OPERATIONS STARTS FOR ADMIN MASTER
Route::get('admin_master','adminController@adminMasterPagination');
Route::post('/insert/post/admin_master', 'adminController@insert');
Route::post('/update/post/admin_master', 'adminController@update');
Route::post('/delete/post/admin_master', 'adminController@delete');
// CRUD OPERATIONS END FOR ADMIN MASTER

// quotation starts
Route::get('quotation', 'quotationController@index');
Route::post('/insert/post/quotation', 'quotationController@insert');
Route::post('/search/post/quotation', 'quotationController@search');
Route::get('quotation_view', 'quotationController@quotationview');
// quotation ends

// order copy starts
Route::get('order_copy', 'orderCopyController@index');
Route::post('/searchQuotation/post/ordercopy', 'orderCopyController@searchQuotation');
Route::post('/searchOrderCopy/post/ordercopy', 'orderCopyController@searchOrderCopy');
Route::post('/insert/post/ordercopy', 'orderCopyController@insert');
Route::post('/update/post/ordercopy', 'orderCopyController@update');
Route::get('ordercopy_view', 'orderCopyController@ordercopyview');
// order copy ends

// amc starts
Route::get('amc', 'amcController@index');
Route::post('/insert/post/amc', 'amcController@insert');
Route::post('/searchAMC/post/amc', 'amcController@searchAMC');
Route::get('amc_view', 'amcController@amcview');
// amc ends

// modernisation starts
Route::get('modernization', 'modernisationController@index');
Route::post('/insert/post/modernisation', 'modernisationController@insert');
Route::post('/searchModern/post/modernisation', 'modernisationController@searchModern');
Route::post('/searchModernTable/post/modernisation', 'modernisationController@searchModernTable');
Route::get('modernization_view', 'modernisationController@modernisationview');
Route::post('/confirm/post/modernisation', 'modernisationController@confirm');
// modernisation ends

// modernisation starts
Route::get('advance_amount', 'advanceAmountController@index');
Route::post('/insert/post/advance_amount', 'advanceAmountController@insert');
Route::post('/searchOrderCopy/post/advance_amount', 'advanceAmountController@searchOrderCopy');
Route::post('/searchAdvanceAmount/post/advance_amount', 'advanceAmountController@searchAdvanceAmount');
Route::post('/searchAllAdvanceAmount/post/advance_amount', 'advanceAmountController@searchAllAdvanceAmount');
// modernisation ends

// Final Billing Starts
Route::get('final_bill', 'finalBillController@index');
Route::post('/insert/post/final_bill', 'finalBillController@insert');
Route::post('/searchBill/post/final_bill', 'finalBillController@searchBill');
Route::post('/searchBillTable/post/final_bill', 'finalBillController@searchBillTable');
Route::post('/getCustomer/post/final_bill', 'finalBillController@getCustomer');
Route::post('/search_address/post/final_bill', 'finalBillController@getCompanyAddress');
// Final Billing Ends

// profile starts
Route::get('profile_master', 'profileController@profileMaster');
Route::post('/profile/profile_update', 'profileController@profileUpdate');
Route::post('/profile/password_update', 'profileController@passwordUpdate');
// profile ends

// Audit Table Code starts
Route::get('audit_quotation', 'auditQuotationController@index');
Route::get('audit_ordercopy', 'auditOrderCopyController@index');
Route::get('audit_amc', 'auditAMCController@index');
Route::get('audit_advance_amount', 'auditAdvanceAmountController@index');
Route::get('audit_modernisation', 'auditModernController@index');
// Audit Table Code ends


/*
------------------------------------------
***** Lift Management Routes Ends
------------------------------------------
*/ 


/* --------------------------------------
 ******* component Routes Starts *******
 --------------------------------------
*/

// account_master starts
Route::get('account_master', 'accountMasterController@index');
Route::post('/insert/post/account_master', 'accountMasterController@insert');
Route::post('/update/post/account_master', 'accountMasterController@update');
Route::post('/delete/post/account_master', 'accountMasterController@delete');
// account_master end

// category_master starts
Route::get('category_master', 'categoryMasterController@index');
Route::post('/insert/post/category_master', 'categoryMasterController@insert');
Route::post('/update/post/category_master', 'categoryMasterController@update');
Route::post('/delete/post/category_master', 'categoryMasterController@delete');
// category_master end

// component_master starts
Route::get('component_master', 'componentMasterController@index');
Route::post('/insert/post/component_master', 'componentMasterController@insert');
Route::post('/update/post/component_master', 'componentMasterController@update');
Route::post('/delete/post/component_master', 'componentMasterController@delete');
// component_master end

// customer_master starts
Route::get('customer_master_components', 'customerMasterCompController@index');
Route::post('/insert/post/customer_master_components', 'customerMasterCompController@insert');
Route::post('/update/post/customer_master_components', 'customerMasterCompController@update');
Route::post('/delete/post/customer_master_components', 'customerMasterCompController@delete');
// customer_master end

// purchase_master starts
Route::get('purchase_master', 'purchaseMasterController@index');
Route::post('/insert/post/purchase_master', 'purchaseMasterController@insert');
Route::post('searchModern/post/purchase_master', 'purchaseMasterController@searchModern');
// purchase_master end

// vendor_master starts
Route::get('vendor_master_components', 'vendorMasterCompController@index');
Route::post('/insert/post/vendor_master_components', 'vendorMasterCompController@insert');
Route::post('/update/post/vendor_master_components', 'vendorMasterCompController@update');
Route::post('/delete/post/vendor_master_components', 'vendorMasterCompController@delete');// vendor_master end

// damage starts
Route::get('damage', 'damageController@index');
Route::post('/insert/post/damage', 'damageController@insert');
// Route::post('/update/post/damage', 'damageController@update');
Route::post('/delete/post/damage', 'damageController@delete');
// damage end

// ledDisplayledDisplay starts
Route::get('led_display', 'ledDisplayController@index');
Route::post('/insert/post/led_display', 'ledDisplayController@insert');
Route::post('/update/post/led_display', 'ledDisplayController@update');
Route::post('/delete/post/led_display', 'ledDisplayController@delete');
// ledDisplay end

// login starts
Route::get('login_details', 'loginController@index');
Route::post('/insert/post/login', 'loginController@insert');
Route::post('/update/post/login', 'loginController@update');
Route::post('/delete/post/login', 'loginController@delete');
// login end

// request starts
Route::get('request', 'requestController@index');
Route::post('/insert/post/request', 'requestController@insert');
Route::post('/update/post/request', 'requestController@update');
Route::post('/delete/post/request', 'requestController@delete');
// request end

// sale starts
Route::get('sale_component', 'saleCompController@index');
Route::post('/insert/post/sale_component', 'saleCompController@insert');
Route::post('/update/post/sale_component', 'saleCompController@update');
Route::post('/delete/post/sale_component', 'saleCompController@delete');
// sale end

// search starts
Route::get('search', 'searchController@index');
Route::post('/insert/post/search', 'searchController@insert');
Route::post('/update/post/search', 'searchController@update');
Route::post('/delete/post/search', 'searchController@delete');
// search end

// track starts
Route::get('track', 'trackController@index');
Route::post('/insert/post/track', 'trackController@insert');
// Route::post('/update/post/track', 'trackController@update');
Route::post('/delete/post/track', 'trackController@delete');
Route::post('/select/post/component', 'trackController@searchComponent');
// track end

// address starts
Route::get('address_master', 'addressMasterController@index');
Route::post('/insert/post/address_master', 'addressMasterController@insert');
Route::post('/update/post/address_master', 'addressMasterController@update');
Route::post('delete/post/address_master', 'addressMasterController@delete');
// address end

/* --------------------------------------
 ******* component Routes Ends *******
 --------------------------------------
*/

 /* --------------------------------------
 ******* HRMS Routes Starts *******
 --------------------------------------
*/

Route::get('designation_levels', 'designationLevelController@index');
Route::post('/insert/post/designation_levels', 'designationLevelController@insert');
Route::post('/update/post/designation_levels', 'designationLevelController@update');
Route::post('/delete/post/designation_levels', 'designationLevelController@delete'); 
Route::get('audit_designation_level', 'designationLevelController@audit');

Route::get('managers_master', 'managerMasterController@index');
Route::post('/insert/post/managers_master', 'managerMasterController@insert');
Route::post('/update/post/managers_master', 'managerMasterController@update');
Route::post('/delete/post/managers_master', 'managerMasterController@delete');
Route::get('audit_managers_master', 'managerMasterController@audit');

Route::get('leave_types', 'leaveTypeController@index');
Route::post('/insert/post/leave_types', 'leaveTypeController@insert');
Route::post('/update/post/leave_types', 'leaveTypeController@update');
Route::post('/delete/post/leave_types', 'leaveTypeController@delete'); 
Route::get('audit_leave_types', 'leaveTypeController@audit');

Route::get('department_master_hrms', 'departmentMasterHRMSController@index');
Route::post('/insert/post/department_master_hrms', 'departmentMasterHRMSController@insert');
Route::post('/update/post/department_master_hrms', 'departmentMasterHRMSController@update');
Route::post('/delete/post/department_master_hrms', 'departmentMasterHRMSController@delete');
Route::get('audit_department_master_hrms', 'departmentMasterHRMSController@audit');

Route::get('designation_master', 'designationMasterController@index');
Route::post('/insert/post/designation_master', 'designationMasterController@insert');
Route::post('/update/post/designation_master', 'designationMasterController@update');
Route::post('/delete/post/designation_master', 'designationMasterController@delete');
Route::get('audit_designation_master', 'designationMasterController@audit');

Route::get('holidays_master', 'holidayMasterController@index');
Route::post('/insert/post/holidays_master', 'holidayMasterController@insert');
Route::post('/update/post/holidays_master', 'holidayMasterController@update');
Route::post('/delete/post/holidays_master', 'holidayMasterController@delete');
Route::get('audit_holiday_master', 'holidayMasterController@audit');

Route::get('payroll_add', 'payrollAddController@index');
Route::post('/insert/post/payroll_add', 'payrollAddController@insert');
Route::post('/update/post/payroll_add', 'payrollAddController@update');
Route::post('/delete/post/payroll_add', 'payrollAddController@delete');
Route::get('audit_payroll_add', 'payrollAddController@audit');

Route::get('payroll_master', 'payrollMasterController@index');
Route::post('/update/post/payroll_master', 'payrollMasterController@update');
Route::post('/delete/post/payroll_master', 'payrollMasterController@delete');
Route::get('audit_payroll_master', 'payrollMasterController@audit');

Route::get('leave_master', 'leaveMasterController@index');
Route::post('/insert/post/leave_master', 'leaveMasterController@insert');
Route::post('/update/post/leave_master', 'leaveMasterController@update');
Route::post('/delete/post/leave_master', 'leaveMasterController@delete');
Route::get('audit_leave_master', 'leaveMasterController@audit');

Route::get('approve_leave', 'approveLeaveController@index');
Route::get('leave_balance_master', 'leaveBalanceController@index');
Route::post('/approve/post/leave_master', 'approveLeaveController@approveLeave');
Route::post('/reject/post/leave_master', 'approveLeaveController@rejectLeave');

Route::get('payroll_default', 'payrollDefaultController@index');
Route::post('/update/post/payroll_default', 'payrollDefaultController@update');
Route::post('/delete/post/payroll_default', 'payrollDefaultController@delete');
Route::get('audit_payroll_default', 'payrollDefaultController@audit');


Route::get('employee_master', 'employeeController@index');
Route::post('/insert/post/employee_master', 'employeeController@insert');
Route::post('/update/post/employee_master', 'employeeController@update');
Route::post('/delete/post/employee_master', 'employeeController@delete');
Route::get('audit_employee_master', 'employeeController@audit');
Route::post('/search_designation/post/employee_master', 'employeeController@getDesignation');

Route::get('week_off', 'weekOffController@index');
Route::post('/update/post/week_off', 'weekOffController@update');

Route::get('report_leaves', 'leaveReportController@index');
Route::post('/report_leaves/mainSearch', 'leaveReportController@reportLeaveDetails');

 /* --------------------------------------
 ******* HRMS Routes Ends *******
 --------------------------------------
*/

 /*---------------------------------------
 ****** Registration Routes starts *******
 -----------------------------------------
 */

// CRUD OPERATIONS STARTS FOR COURSE MASTER
Route::get('course_master','courseMasterController@index');
Route::post('/insert/post/course_master', 'courseMasterController@insert');
Route::post('/update/post/course_master', 'courseMasterController@update');
Route::post('/delete/post/course_master', 'courseMasterController@delete');
Route::get('audit_course_master', 'courseMasterController@courseView');
// CRUD OPERATIONS END FOR COURSE MASTER

// CRUD OPERATIONS STARTS FOR DEPARTMENT MASTER
Route::get('department_master','departmentMasterController@index');
Route::post('/insert/post/department_master', 'departmentMasterController@insert');
Route::post('/update/post/department_master', 'departmentMasterController@update');
Route::post('/delete/post/department_master', 'departmentMasterController@delete');
Route::get('audit_department_master', 'departmentMasterController@departmentView');
// CRUD OPERATIONS END FOR DEPARTMENT MASTER

// CRUD OPERATIONS STARTS FOR COLLAGE MASTER
Route::get('collage_master','collageMasterController@index');
Route::post('/insert/post/collage_master', 'collageMasterController@insert');
Route::post('/update/post/collage_master', 'collageMasterController@update');
Route::post('/delete/post/collage_master', 'collageMasterController@delete');
Route::get('audit_collage_master', 'collageMasterController@collageView');
// CRUD OPERATIONS END FOR COLLAGE MASTER

// CRUD OPERATIONS STARTS FOR WORKSHOP MASTER
Route::get('workshop_master','workshopMasterController@index');
Route::post('/insert/post/workshop_master', 'workshopMasterController@insert');
Route::post('/update/post/workshop_master', 'workshopMasterController@update');
Route::post('/delete/post/workshop_master', 'workshopMasterController@delete');
Route::get('audit_workshop_master', 'workshopMasterController@workshopView');
// CRUD OPERATIONS END FOR WORKSHOP MASTER

// CRUD OPERATIONS STARTS FOR OCCUPATION MASTER
Route::get('occupation_master','occupationController@index');
Route::post('/insert/post/occupation_master', 'occupationController@insert');
Route::post('/update/post/occupation_master', 'occupationController@update');
Route::post('/delete/post/occupation_master', 'occupationController@delete');
Route::get('audit_occupation_master', 'occupationController@occupationView');
// CRUD OPERATIONS END FOR OCCUPATION MASTER

// CRUD OPERATIONS STARTS FOR PAYMENT MASTER
Route::get('payment_master','paymentController@index');
Route::post('/insert/post/payment_master', 'paymentController@insert');
Route::post('/update/post/payment_master', 'paymentController@update');
Route::post('/delete/post/payment_master', 'paymentController@delete');
Route::get('audit_payment_master', 'paymentController@paymentView');
// CRUD OPERATIONS END FOR PAYMENT MASTER

// CRUD OPERATIONS STARTS FOR ADDRESS MASTER
Route::get('address_master','addressMasterController@index');
Route::post('/insert/post/address_master', 'addressMasterController@insert');
Route::post('/update/post/address_master', 'addressMasterController@update');
Route::post('/delete/post/address_master', 'addressMasterController@delete');
Route::get('audit_address_master', 'addressMasterController@audit');
// CRUD OPERATIONS END FOR ADDRESS MASTER

// CRUD OPERATIONS STARTS FOR QUESTION MASTER
Route::get('question_master','questionMasterController@index');
Route::post('/insert/post/question_master', 'questionMasterController@insert');
Route::post('/update/post/question_master', 'questionMasterController@update');
Route::post('/delete/post/question_master', 'questionMasterController@delete');
Route::get('audit_question_master', 'questionMasterController@audit');

// CRUD OPERATIONS END FOR QUESTION MASTER

// sms_account_master start
Route::get('sms_account_master','smsAccountMasterController@index');
Route::post('/insert/post/sms_account_master', 'smsAccountMasterController@insert');
Route::post('/update/post/sms_account_master', 'smsAccountMasterController@update');
Route::post('/delete/post/sms_account_master', 'smsAccountMasterController@delete');
Route::get('audit_sms_account_master', 'smsAccountMasterController@audit');
// sms_account_master end


// CRUD OPERATIONS STARTS FOR COURSE REGISTRATION 
Route::get('course_reg','CRegController@index');
Route::post('/insert/post/course_reg', 'CRegController@insert');
Route::post('/update/post/course_reg', 'CRegController@update');
Route::post('/delete/post/course_reg', 'CRegController@delete');
Route::post('/get_course_data/post/course_reg', 'CRegController@getCourseData');
Route::post('/get_course_payment_data/post/course_reg', 'CRegController@getCoursePaymentData');
Route::post('/update_payment_transaction_image/post/course_reg', 'CRegController@UpdatePaymentTransactionImage');
Route::get('audit_course_reg', 'CRegController@CourseRegView');
Route::get('audit_course_payment', 'CRegController@CoursePaymentView');
Route::post('/select/post/address_master', 'CRegController@searchAddress');
Route::post('/send_sms_details/post/course_reg', 'CRegController@smsDetails');

// CRUD OPERATIONS END FOR  COURSE REGISTRATION

// CRUD OPERATIONS STARTS FOR INTERNSHIP REGISTRATION 

Route::get('internship_reg','IRegController@index');
Route::post('/insert/post/internship_reg', 'IRegController@insert');
Route::post('/update/post/internship_reg', 'IRegController@update');
Route::post('/delete/post/internship_reg', 'IRegController@delete');
Route::post('/get_internship_data/post/internship_reg', 'IRegController@getInternshipData');
Route::post('/get_int_payment_data/post/internship_reg', 'IRegController@getIntPaymentData');
Route::post('/update_payment_transaction_image/post/internship_reg', 'IRegController@UpdatePaymentTransactionImage');
Route::get('audit_internship_reg', 'IRegController@InternshipRegView');
Route::post('/admin_report_registration/post/internship_reg', 'reportAdminRegistrationController@updateInternshipReg');
Route::post('/select/post/address_master', 'IRegController@searchAddress');
Route::post('/send_sms_details/post/internship_reg', 'IRegController@smsDetails');

Route::post('/admin_report_registration/post/course_reg', 'reportAdminRegistrationController@updateCourseReg');

// Route::get('audit_course_payment', 'IRegController@InternshipPaymentView');

//project_registration start
Route::get('project_reg','PRegController@index');
Route::post('/insert/post/project_reg', 'PRegController@insert');
Route::post('/update/post/project_reg', 'PRegController@update');
Route::post('/delete/post/project_reg', 'PRegController@delete');
Route::post('/get_project_data/post/project_reg', 'PRegController@getProjectData');
Route::post('/get_pro_payment_data/post/project_reg', 'PRegController@getProPaymentData');
Route::post('/update_payment_transaction_image/post/project_reg', 'PRegController@UpdatePaymentTransactionImage');
Route::get('audit_project_reg', 'PRegController@ProjectRegView');
Route::post('/admin_report_registration/post/project_reg', 'reportAdminRegistrationController@updateProjectReg');
Route::post('/send_sms_details/post/project_reg', 'PRegController@smsDetails');
//project_registration end


//workshop_registration start
Route::get('workshop_reg','WRegController@index');
Route::post('/insert/post/workshop_reg', 'WRegController@insert');
Route::post('/update/post/workshop_reg', 'WRegController@update');
Route::post('/delete/post/workshop_reg', 'WRegController@delete');
Route::post('/search_collage_address/post/workshop_reg', 'WRegController@searchCollageAddress');
Route::post('/get_ws_payment_data/post/workshop_reg', 'WRegController@getWsPaymentData');
Route::post('/get_workshop_data/post/workshop_reg', 'WRegController@getWorkshopData');
Route::post('/update_payment_transaction_image/post/workshop_reg', 'WRegController@UpdatePaymentTransactionImage');
Route::get('audit_workshop_reg', 'WRegController@WorkshopRegView');
Route::post('/admin_report_registration/post/workshop_reg', 'reportAdminRegistrationController@updateWorkshopReg');
Route::post('/send_sms_details/post/workshop_reg', 'WRegController@smsDetails');
Route::post('set_workshop_id/post/workshop_reg', 'WRegController@setWorkshopID');

// Route::post('/import/post/workshop_reg', 'ImportExportController@import')->name('import');
Route::post('import', 'ImportExportController@import')->name('import');
Route::get('export', 'ImportExportController@export')->name('export');
Route::get('importexport', 'ImportExportController@importExportView');
Route::post('/send_sms_details/post/workshop_reg', 'WRegController@smsDetails');

//workshop_registration end


//admin_report start
Route::post('/get_pending_registration/admin_report_registration', 'reportAdminRegistrationController@getPendingDetails');
Route::post('/get_enquiry_registration/admin_report_registration', 'reportAdminRegistrationController@getEnquiryDetails');
Route::post('/get_paid_registration/admin_report_registration', 'reportAdminRegistrationController@getPaidDetails');
Route::post('/get_all_registration/admin_report_registration', 'reportAdminRegistrationController@getAllDetails');
Route::post('/get_school_details/admin_report_registration', 'reportAdminRegistrationController@getSchoolDetails');
Route::post('/get_school_details_occupation/admin_report_registration', 'reportAdminRegistrationController@getSchoolDetailsOccupation');
//admin_report end

//send_message start
Route::get('send_message', 'sendMessageController@index');
Route::post('/insert/post/send_message', 'sendMessageController@insert');
// Route::post('/update/post/send_message', 'sendMessageController@update');
// Route::post('/delete/post/send_message', 'sendMessageController@delete');
//send_message start


// admin_dashboard start
Route::get('admin_dashboard','adminDashboardController@index');


Route::get('admin_report_registration','reportAdminRegistrationController@reportRegistration');
Route::post('/admin_report_registration/mainSearch', 'reportAdminRegistrationController@reportRegistrationDetails');
// admin_dashboard end

//question_config start

Route::get('question_config','questionConfigController@index');
Route::post('/select/post/question_config', 'questionConfigController@searchRegStatus');

Route::post('/insert/post/question_config', 'questionConfigController@insert');
Route::post('/delete/post/question_config', 'questionConfigController@delete');
Route::get('audit_question_config', 'questionConfigController@audit');

//question_config end

//message_provider_master start

Route::get('message_provider_master','messageProviderController@index');
Route::post('/insert/post/message_provider_master', 'messageProviderController@insert');
Route::post('/update/post/message_provider_master', 'messageProviderController@update');
Route::post('/delete/post/message_provider_master', 'messageProviderController@delete');
Route::get('audit_message_provider_master', 'messageProviderController@audit');
//message_provider_master end

// sms_config start
Route::get('sms_config','smsConfigController@index');
Route::post('/insert/post/sms_config', 'smsConfigController@insert');
Route::post('/update/post/sms_config', 'smsConfigController@update');
Route::post('/delete/post/sms_config', 'smsConfigController@delete');
Route::get('audit_sms_config', 'smsConfigController@audit');

Route::post('/select/post/sms_config', 'smsConfigController@searchAccount');
// sms_config end

// sms_report start
Route::get('sms_report','smsReportController@reportRegistration');
Route::post('/sms_report/mainSearch', 'smsReportController@reportRegistrationDetails');
Route::post('/sms_report/sendMailSms', 'smsReportController@sendSmsMail');
// sms_report end

// feedback_login start

Route::get('feedback_login','feedbackLoginController@index');
Route::post('check_login/post/feedback_login','feedbackLoginController@checkLogin')->name('feedback_login_submit');

// feedback_login end

//feedback form start
Route::get('feedback_form','feddbackFormController@index');
Route::post('/get_url_data/post/feedback_form', 'feddbackFormController@getUrlData');
Route::post('/get_feedback_data/post/feedback_form', 'feddbackFormController@insert');
Route::get('thank_you', 'feddbackFormController@thankYou');
//feedback form end

//feedback report start
Route::get('feedback_report','feedbackReportController@reportRegistration');
Route::post('/select/post/feedback_report', 'feedbackReportController@searchTitle');
Route::post('/feedback_report/mainSearch', 'feedbackReportController@reportRegistrationDetails');
Route::post('/get_option/post/feedback_report', 'feedbackReportController@getOption');
Route::post('/get_feedback_data/post/feedback_report', 'feedbackReportController@getFeedbackData');
Route::post('/feedback_report/ajaxRating', 'feedbackReportController@getOverallRating');
//feedback report end

 /*---------------------------------------
 ****** Registration Routes Ends *******
 -----------------------------------------
 */

 // Billing Starts
Route::get('company_reg','companyController@index');
Route::post('/insert/post/company_reg', 'companyController@insert');
Route::post('/update/post/company_reg', 'companyController@update');
Route::post('/delete/post/company_reg', 'companyController@delete');
Route::get('audit_company_reg', 'companyController@audit');

//product_master start
Route::get('product_master', 'productMasterController@index');
Route::post('/insert/post/product_master', 'productMasterController@insert');
Route::post('/update/post/product_master', 'productMasterController@update');
Route::post('/update_stock/post/product_master', 'productMasterController@updateStock');
Route::post('/delete/post/product_master', 'productMasterController@delete');
Route::get('audit_product_master', 'productMasterController@audit');

Route::get('vendor_master','vendorMasterController@index');
Route::post('/insert/post/vendor_master', 'vendorMasterController@insert');
Route::post('/update/post/vendor_master', 'vendorMasterController@update');
Route::post('/delete/post/vendor_master', 'vendorMasterController@delete');
Route::get('audit_vendor_master', 'vendorMasterController@audit');

Route::get('customer_master','customerMasterController@index');
Route::post('/insert/post/customer_master', 'customerMasterController@insert');
Route::post('/update/post/customer_master', 'customerMasterController@update');
Route::post('/delete/post/customer_master', 'customerMasterController@delete');
Route::get('audit_customer_master', 'customerMasterController@audit');

Route::get('gst_master','gstMasterController@index');
Route::post('/insert/post/gst_master', 'gstMasterController@insert');
Route::post('/update/post/gst_master', 'gstMasterController@update');
Route::post('/delete/post/gst_master', 'gstMasterController@delete');
Route::get('audit_gst_master', 'gstMasterController@audit');

// sale 
Route::get('sale','saleController@index');
Route::post('/insert/post/sale', 'saleController@insert');
Route::post('/update/post/sale', 'saleController@update');
Route::get('audit_sale', 'saleController@audit');
Route::post('/insert_product/post/sale', 'saleController@insertGetProduct');
Route::post('/get_product/post/sale', 'saleController@getProduct');
Route::post('/get_cus_details/post/sale', 'saleController@getCusDetails');
Route::post('/search_payment_history/post/sale', 'saleController@getPaymentHistory');
Route::post('/get_product_hsn/post/sale', 'saleController@getProductHSN');
Route::post('/get_sale_data/post/sale', 'saleController@getSaleData');
Route::post('/get_sale_table/post/sale', 'saleController@getSaleTable');
Route::post('/remove_product_qty/post/sale', 'saleController@removeProductQTY');
Route::post('/check_product_qty/post/sale', 'saleController@checkProductQTY');
Route::post('/remove_product_qty_edit_update/post/sale', 'saleController@removeProductQTYEditUpdate');
Route::post('/delete_bill/sale', 'saleController@delete');

Route::get('consume_products', 'consumeController@index');
Route::post('/insert/post/consume_products', 'consumeController@insert');

// purchase
Route::get('purchase','purchaseController@index');
Route::post('/insert/post/purchase', 'purchaseController@insert');
Route::post('/update/post/purchase', 'purchaseController@update');
Route::post('/delete/post/purchase', 'purchaseController@delete');
Route::get('audit_purchase', 'purchaseController@audit');
Route::post('/insert_product/post/purchase', 'purchaseController@insertGetProduct');
Route::post('/get_product/post/purchase', 'purchaseController@getProduct');
Route::post('/get_vendor_gstin/post/purchase', 'purchaseController@getVendorGSTIN');
Route::post('/search_payment_history/post/purchase', 'purchaseController@getPaymentHistory');
Route::post('/get_product_hsn/post/purchase', 'purchaseController@getProductHSN');
Route::post('/get_purchase_data/post/purchase', 'purchaseController@getPurchaseData');
Route::post('/get_purchase_table/post/purchase', 'purchaseController@getPurchaseTable');
Route::post('/add_product_qty/post/purchase', 'purchaseController@addProductQTY');
Route::post('/check_vendor_exist/post/purchase', 'purchaseController@checkVendorExist');
Route::post('/remove_product_qty_edit_update/post/purchase', 'purchaseController@removeProductQTYEditUpdate');
Route::post('/search_payment_history_update/post/purchase', 'purchaseController@searchPaymentHistoryUpdate');
Route::post('/delete_bill/purchase', 'purchaseController@delete');

// debit
Route::get('debit','debitController@index');
Route::post('/insert/post/debit', 'debitController@insert');
Route::post('/update/post/debit', 'debitController@update');
Route::post('/delete/post/debit', 'debitController@delete');
Route::get('audit_debit', 'debitController@audit');
Route::post('/insert_product/post/debit', 'debitController@insertGetProduct');
Route::post('/get_product/post/debit', 'debitController@getProduct');
Route::post('/get_cus_details/post/debit', 'debitController@getCusDetails');
Route::post('/search_payment_history/post/debit', 'debitController@getPaymentHistory');
Route::post('/get_product_hsn/post/debit', 'debitController@getProductHSN');
Route::post('/get_debit_data/post/debit', 'debitController@getDebitData');
Route::post('/get_debit_table/post/debit', 'debitController@getDebitTable');
Route::post('/remove_product_qty/post/debit', 'debitController@removeProductQTY');
Route::post('/check_product_qty/post/debit', 'debitController@checkProductQTY');
Route::post('/remove_product_qty_edit_update/post/debit', 'debitController@removeProductQTYEditUpdate');
Route::post('/get_cus_details_from_sale_no/post/debit', 'debitController@getCusDetailsFromSaleNo');

// credit
Route::get('credit','creditController@index');
Route::post('/insert/post/credit', 'creditController@insert');
Route::post('/update/post/credit', 'creditController@update');
Route::post('/delete/post/credit', 'creditController@delete');
Route::get('audit_credit', 'creditController@audit');
Route::post('/insert_product/post/credit', 'creditController@insertGetProduct');
Route::post('/get_product/post/credit', 'creditController@getProduct');
Route::post('/get_vendor_gstin/post/credit', 'creditController@getVendorGSTIN');
Route::post('/search_payment_history/post/credit', 'creditController@getPaymentHistory');
Route::post('/get_product_hsn/post/credit', 'creditController@getProductHSN');
Route::post('/get_credit_data/post/credit', 'creditController@getCreditData');
Route::post('/get_credit_table/post/credit', 'creditController@getCreditTable');
Route::post('/add_product_qty/post/credit', 'creditController@addProductQTY');
Route::post('/check_vendor_exist/post/credit', 'creditController@checkVendorExist');
Route::post('/remove_product_qty_edit_update/post/credit', 'creditController@removeProductQTYEditUpdate');
Route::post('/search_payment_history_update/post/credit', 'creditController@searchPaymentHistoryUpdate');

Route::get('sale_details','saleDetailsController@index');
Route::post('/insert_payment_history_pay/post/sale_details', 'saleDetailsController@payAmount');
Route::post('/insert_payment_history_receive/post/sale_details', 'saleDetailsController@receiveAmount');
Route::post('/get_payment_history_receive/post/sale_details', 'saleDetailsController@getPaymentHistory');

Route::get('purchase_details','purchaseDetailsController@index');
Route::post('/insert_payment_history_pay/post/purchase_details', 'purchaseDetailsController@payAmount');
Route::post('/insert_payment_history_receive/post/purchase_details', 'purchaseDetailsController@receiveAmount');
Route::post('/get_payment_history_receive/post/purchase_details', 'purchaseDetailsController@getPaymentHistory');

Route::get('admin_dashboard', 'adminDashboardController@index');

Route::get('report', 'reportController@index');
Route::post('/get_details/post/report', 'reportController@getReportDetails');
Route::post('/get_cus_name/post/report', 'reportController@getCusDetails');
Route::post('/get_vendor_name/post/report', 'reportController@getVendorDetails');

Route::post('report_data', 'reportExcel@excelGSTR3B')->name('report_data');
Route::post('report_sale', 'reportExcel@excelSale')->name('report_sale');
Route::post('report_purchase', 'reportExcel@excelPurchase')->name('report_purchase');
Route::post('report_sale_tally', 'reportExcel@excelSaleTally')->name('report_sale_tally');
Route::post('report_purchase_tally', 'reportExcel@excelPurchaseTally')->name('report_purchase_tally');

Route::get('last_update_product', 'productMasterController@getLastUpdatedProducts');

Route::get('billing_quotation','billingQuotationController@index');
Route::post('/insert/post/billing_quotation', 'billingQuotationController@insert');
Route::post('/update/post/billing_quotation', 'billingQuotationController@update');
Route::post('/insert_product/post/billing_quotation', 'billingQuotationController@insertGetProduct');
Route::post('/get_product/post/billing_quotation', 'billingQuotationController@getProduct');
Route::post('/get_cus_details/post/billing_quotation', 'billingQuotationController@getCusDetails');
Route::post('/search_payment_history/post/billing_quotation', 'billingQuotationController@getPaymentHistory');
Route::post('/get_product_hsn/post/billing_quotation', 'billingQuotationController@getProductHSN');
Route::post('/get_sale_data/post/billing_quotation', 'billingQuotationController@getSaleData');
Route::post('/get_sale_table/post/billing_quotation', 'billingQuotationController@getSaleTable');
Route::post('/remove_product_qty/post/billing_quotation', 'billingQuotationController@removeProductQTY');
Route::post('/check_product_qty/post/billing_quotation', 'billingQuotationController@checkProductQTY');
Route::post('/remove_product_qty_edit_update/post/billing_quotation', 'billingQuotationController@removeProductQTYEditUpdate');
Route::post('/delete_bill/billing_quotation', 'billingQuotationController@delete');
Route::get('billing_quotation_details', 'billingQuotationController@getQuotationData');
 // Billing Ends

Route::get('add_product_purchase','addProductPurchaseController@index');
Route::get('product_consume_history','addProductPurchaseController@productConsume');
Route::post('/insert/post/add_product_purchase', 'addProductPurchaseController@insert');
Route::post('/update/post/add_product_purchase', 'addProductPurchaseController@update');
Route::post('delete/post/add_product_purchase', 'addProductPurchaseController@delete');
Route::post('/get_product_details/post/add_product_purchase','addProductPurchaseController@getProductDetails');
Route::post('/consume_product/post/add_product_purchase','addProductPurchaseController@consumeProduct');


Route::get('add_sale_product','addSaleProductController@index');
Route::post('/get_product_details/post/add_sale_product','addSaleProductController@getProductDetails');
Route::post('/insert/post/add_sale_product', 'addSaleProductController@insert');
Route::get('sale_product_history','addSaleProductController@saleProductroductHistory');

Route::get('barcode_generator','barcodeGeneratorController@index');
Route::post('/insert/post/barcode_generator', 'barcodeGeneratorController@insert');

Auth::routes();

// login
Route::get('/', function() {
	return view('auth.login');
});

Route::get('/logout', function() {
	Auth::logout();
    // Session::flush();
	return view('auth.login');
});

