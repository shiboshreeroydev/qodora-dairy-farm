<?php
// Module registry: key => [title, group, table, fields]
// Field spec: "name|Label|type|extra|*"  (* = required)
// types: text textarea rich number decimal date time datetime bool select rel file image email url jsonrows hidden
// select extra: comma options. rel extra: "table:label_column".
return [
 // ---------- Inventory ----------
 'products'=>['Product','Inventory','products',[
   'name|Product Name|text||*','category_id|Category|rel|product_categories:name','unit_id|Unit|rel|units:name','store_id|Store|rel|stores:name',
   'sku|SKU / Code|text','stock|Stock Quantity|decimal','purchase_price|Purchase Price|decimal','sale_price|Sale Price|decimal','image|Image|image','description|Description|textarea','status|Status|select|Active,Inactive']],
 'product-categories'=>['Product Category','Inventory','product_categories',['name|Name|text||*','description|Description|textarea','status|Status|select|Active,Inactive']],
 'stores'=>['Store','Inventory','stores',['name|Store Name|text||*','location|Location|text','manager|Manager|text','phone|Phone|text','status|Status|select|Active,Inactive']],
 'suppliers'=>['Supplier','Inventory','suppliers',['name|Supplier Name|text||*','company|Company|text','phone|Phone|text','email|Email|email','address|Address|textarea','status|Status|select|Active,Inactive']],
 'units'=>['Unit','Inventory','units',['name|Unit Name|text||*','short_name|Short Name|text','status|Status|select|Active,Inactive']],
 'purchases'=>['Purchase','Inventory','purchases',[
   'product_id|Product|rel|products:name|*','supplier_id|Supplier|rel|suppliers:name','store_id|Store|rel|stores:name','date|Purchase Date|date||*',
   'quantity|Quantity|decimal||*','unit_price|Unit Price|decimal||*','total|Total|decimal','note|Note|textarea','status|Status|select|Received,Pending,Cancelled']],
 'sales'=>['Sales','Inventory','sales',[
   'product_id|Product|rel|products:name|*','customer|Customer Name|text','date|Sale Date|date||*','quantity|Quantity|decimal||*',
   'unit_price|Unit Price|decimal||*','total|Total|decimal','note|Note|textarea','status|Status|select|Completed,Pending,Cancelled']],
 'issues'=>['Issue','Inventory','issues',[
   'product_id|Product|rel|products:name|*','issued_to|Issued To|text||*','date|Issue Date|date||*','quantity|Quantity|decimal||*','purpose|Purpose|textarea','status|Status|select|Issued,Returned']],
 // ---------- Branch ----------
 'branches'=>['Branch','Branch','branches',[
   'name|Branch Name|text||*','name_bn|Branch Name (Bangla)|text','code|Branch Code|text','eiin|EIIN|text','college_code|College Code|text',
   'address|Address|textarea','phone|Phone|text','email|Email|email','website|Website|url','principal|Principal Name|text','status|Status|select|Active,Inactive']],
 // ---------- Frontend CMS ----------
 'frontend-menus'=>['Frontend Menu','Frontend','frontend_menus',[
   'title|Menu Title|text||*','url|URL|text||*','parent_id|Parent Menu|rel|frontend_menus:title','position|Position|number','icon|Icon|text','is_published|Published|bool','open_new_tab|Open New Tab|bool']],
 'sliders'=>['Slider','Frontend','sliders',['title|Title|text||*','subtitle|Subtitle|text','image|Image|image','link|Link URL|text','position|Position|number','is_published|Published|bool']],
 'features'=>['Features','Frontend','features',['title|Title|text||*','icon|Icon|text','description|Description|textarea','image|Image|image','position|Position|number','is_published|Published|bool']],
 'testimonials'=>['Testimonial','Frontend','testimonials',['name|Name|text||*','designation|Designation|text','message|Message|textarea||*','photo|Photo|image','rating|Rating (1-5)|number','is_published|Published|bool']],
 'services'=>['Service','Frontend','services',['title|Title|text||*','icon|Icon|text','description|Description|textarea','image|Image|image','position|Position|number','is_published|Published|bool']],
 'videos'=>['Video Gallery','Frontend','videos',['title|Title|text||*','youtube_url|YouTube URL|url||*','thumbnail|Thumbnail|image','description|Description|textarea','is_published|Published|bool']],
 'gallery-categories'=>['Gallery Category','Frontend','gallery_categories',['name|Category Name|text||*','is_published|Published|bool']],
 'galleries'=>['Photo Gallery','Frontend','galleries',['title|Title|text||*','category_id|Category|rel|gallery_categories:name','image|Image|image','description|Description|textarea','is_published|Published|bool']],
 'notices'=>['Notice','Frontend','notices',[
   'title|Notice Title|text||*','slug|Slug|text','date|Notice Date|date||*','description|Description|rich','attachment|Attachment|file',
   'is_published|Published|bool','show_on_home|Show on Homepage / Ticker|bool']],
 // ---------- Reception ----------
 'enquiries'=>['Enquiry','Reception','enquiries',['name|Name|text||*','phone|Phone|text','email|Email|email','reference_id|Reference|rel|reception_configs:name','date|Date|date','description|Description|textarea','status|Status|select|Pending,Follow Up,Closed']],
 'postals'=>['Postal','Reception','postals',['type|Type|select|Receive,Dispatch|*','reference_no|Reference No|text','from_to|From / To|text','date|Date|date','subject|Subject|text','description|Description|textarea','attachment|Attachment|file','status|Status|select|Pending,Delivered']],
 'call-logs'=>['Call Log','Reception','call_logs',['name|Caller Name|text||*','phone|Phone|text','call_type_id|Call Type|rel|reception_configs:name','date|Date|date','time|Time|time','description|Description|textarea','status|Status|select|Pending,Completed']],
 'visitor-logs'=>['Visitor Log','Reception','visitor_logs',['name|Visitor Name|text||*','phone|Phone|text','purpose_id|Purpose|rel|reception_configs:name','meet_with|Meet With|text','date|Date|date','in_time|In Time|time','out_time|Out Time|time','id_card_no|ID Card No|text','status|Status|select|In,Out']],
 'complaints'=>['Complaint','Reception','complaints',['name|Name|text||*','phone|Phone|text','complaint_type_id|Complaint Type|rel|reception_configs:name','date|Date|date','description|Description|textarea','action_taken|Action Taken|textarea','status|Status|select|Pending,In Progress,Resolved']],
 'reception-configs'=>['Reception Config','Reception','reception_configs',['config_type|Config Type|select|Reference,Purpose,Call Type,Visitor Type,Complaint Type|*','name|Name|text||*','status|Status|select|Active,Inactive']],
 // ---------- Admission / Students ----------
 'students'=>['Student','Admission','students',[
   'branch_id|Branch|rel|branches:name','registration_no|Registration No|text','roll|Roll No|text',
   'name_en|Student Name (English)|text||*','name_bn|Student Name (Bangla)|text',
   'class_id|Class|rel|school_classes:name|*','section_id|Section|rel|sections:name','session_id|Session|rel|academic_sessions:name','category_id|Student Category|rel|student_categories:name',
   'gender|Gender|select|Male,Female,Other','date_of_birth|Date of Birth|date','blood_group|Blood Group|select|A+,A-,B+,B-,AB+,AB-,O+,O-',
   'religion|Religion|select|Islam,Hinduism,Buddhism,Christianity,Other','nationality|Nationality|text',
   'phone|Mobile No|text','email|Email|email','photo|Photo|image',
   'father_name|Father Name|text','father_phone|Father Mobile|text','father_occupation|Father Occupation|text',
   'mother_name|Mother Name|text','mother_phone|Mother Mobile|text','mother_occupation|Mother Occupation|text',
   'guardian_id|Guardian / Parent|rel|guardians:name','guardian_relation|Guardian Relation|text',
   'present_address|Present Address|textarea','permanent_address|Permanent Address|textarea',
   'previous_school|Previous School|text','admission_date|Admission Date|date',
   'status|Status|select|Active,Inactive,Alumni','login_active|Login Active|bool','deactivate_reason|Deactivate Reason|text']],
 'online-admissions'=>['Online Admission','Admission','online_admissions',[
   'branch_id|Branch|rel|branches:name','class_id|Applying Class|rel|school_classes:name|*','session_id|Session|rel|academic_sessions:name',
   'name_en|Student Name (English)|text||*','name_bn|Student Name (Bangla)|text','gender|Gender|select|Male,Female,Other','date_of_birth|Date of Birth|date',
   'blood_group|Blood Group|select|A+,A-,B+,B-,AB+,AB-,O+,O-','religion|Religion|select|Islam,Hinduism,Buddhism,Christianity,Other',
   'phone|Mobile No|text||*','email|Email|email','photo|Photo|image',
   'father_name|Father Name|text','father_phone|Father Mobile|text','mother_name|Mother Name|text','mother_phone|Mother Mobile|text',
   'guardian_name|Guardian Name|text','guardian_phone|Guardian Mobile|text','guardian_relation|Guardian Relation|text',
   'present_address|Present Address|textarea','permanent_address|Permanent Address|textarea','previous_school|Previous School|text',
   'status|Status|select|Pending,Approved,Rejected','note|Admin Note|textarea']],
 'student-categories'=>['Student Category','Admission','student_categories',['name|Category Name|text||*','description|Description|textarea','status|Status|select|Active,Inactive']],
 'guardians'=>['Parent / Guardian','Parents','guardians',[
   'name|Guardian Name|text||*','relation|Relation|select|Father,Mother,Guardian,Other','phone|Mobile No|text||*','email|Email|email',
   'occupation|Occupation|text','address|Address|textarea','photo|Photo|image','status|Status|select|Active,Inactive','login_active|Login Active|bool']],
 'employees'=>['Employee','Employee','employees',[
   'branch_id|Branch|rel|branches:name','employee_id|Employee ID|text','name|Employee Name|text||*','name_bn|Name (Bangla)|text',
   'type|Employee Type|select|Teacher,Staff|*','designation|Designation|text','department|Department|text','subject_id|Subject|rel|subjects:name',
   'phone|Mobile No|text','email|Email|email','photo|Photo|image','date_of_birth|Date of Birth|date','gender|Gender|select|Male,Female,Other',
   'blood_group|Blood Group|select|A+,A-,B+,B-,AB+,AB-,O+,O-','address|Address|textarea','joining_date|Joining Date|date',
   'basic_salary|Basic Salary|decimal','qualification|Qualification|text','experience|Experience|text',
   'facebook|Facebook|url','twitter|Twitter / X|url','linkedin|LinkedIn|url',
   'status|Status|select|Active,Inactive','login_active|Login Active|bool']],
 // ---------- Card & Certificate ----------
 'card-templates'=>['Card Template','Card Management','card_templates',[
   'name|Template Name|text||*','card_type|Card Type|select|Student ID,Employee ID,Admit Card|*','background|Background Image|image',
   'header_text|Header Text|text','footer_text|Footer Text|text','signature|Signature Image|image','primary_color|Primary Color|text','status|Status|select|Active,Inactive']],
 'certificate-templates'=>['Certificate Template','Certificate','certificate_templates',[
   'name|Template Name|text||*','certificate_type|Certificate Type|select|Student,Employee|*','background|Background Image|image',
   'title|Certificate Title|text','body|Body Text (use {name} {class} {roll} {reg} {session})|rich','signature|Signature Image|image','status|Status|select|Active,Inactive']],
 // ---------- HR ----------
 'salary-templates'=>['Salary Template','HR','salary_templates',[
   'name|Template Name|text||*','basic_salary|Basic Salary|decimal||*',
   'allowances|Allowances (one per line: Name:Amount)|jsonrows','deductions|Deductions (one per line: Name:Amount)|jsonrows','status|Status|select|Active,Inactive']],
 'salary-assigns'=>['Salary Assign','HR','salary_assigns',[
   'employee_id|Employee|rel|employees:name|*','template_id|Salary Template|rel|salary_templates:name|*',
   'basic_salary|Basic Salary|decimal','total_allowance|Total Allowance|decimal','total_deduction|Total Deduction|decimal','gross_salary|Gross / Net Payable|decimal','status|Status|select|Active,Inactive']],
 'salary-payments'=>['Salary Payment','HR','salary_payments',[
   'employee_id|Employee|rel|employees:name|*','month|Month|select|January,February,March,April,May,June,July,August,September,October,November,December|*','year|Year|number||*',
   'payable|Payable Amount|decimal||*','paid|Paid Amount|decimal','due|Due Amount|decimal','payment_date|Payment Date|date','payment_method|Payment Method|select|Cash,Bank,bKash,Nagad','account_id|Account|rel|accounts:name','note|Note|textarea','status|Status|select|Paid,Partial,Unpaid']],
 'advance-salaries'=>['Advance Salary','HR','advance_salaries',[
   'employee_id|Employee|rel|employees:name|*','amount|Amount|decimal||*','request_date|Request Date|date','reason|Reason|textarea',
   'status|Status|select|Pending,Approved,Rejected,Paid','approved_by|Approved By|text','note|Note|textarea']],
 'leave-categories'=>['Leave Category','HR','leave_categories',['name|Category Name|text||*','days|Allowed Days / Year|number','status|Status|select|Active,Inactive']],
 'leave-requests'=>['Leave Request','HR','leave_requests',[
   'employee_id|Employee|rel|employees:name|*','category_id|Leave Category|rel|leave_categories:name','from_date|From Date|date||*','to_date|To Date|date||*',
   'reason|Reason|textarea','attachment|Attachment|file','status|Status|select|Pending,Approved,Rejected','note|Admin Note|textarea']],
 'awards'=>['Award','HR','awards',['employee_id|Employee|rel|employees:name','student_id|Student|rel|students:name_en','title|Award Title|text||*','date|Date|date','description|Description|textarea','image|Image|image']],
 // ---------- Academic ----------
 'classes'=>['Class','Academic','school_classes',['name|Class Name|text||*','numeric_value|Numeric Value|number','position|Position|number','status|Status|select|Active,Inactive']],
 'sections'=>['Section','Academic','sections',['name|Section Name|text||*','class_id|Class|rel|school_classes:name','capacity|Capacity|number','room_no|Room No|text','status|Status|select|Active,Inactive']],
 'class-teachers'=>['Assign Class Teacher','Academic','class_teachers',['class_id|Class|rel|school_classes:name|*','section_id|Section|rel|sections:name','employee_id|Class Teacher|rel|employees:name|*','session_id|Session|rel|academic_sessions:name','status|Status|select|Active,Inactive']],
 'subjects'=>['Subject','Academic','subjects',['name|Subject Name|text||*','code|Subject Code|text','type|Subject Type|select|Compulsory,Optional,Elective','full_marks|Full Marks|number','pass_marks|Pass Marks|number','status|Status|select|Active,Inactive']],
 'subject-assigns'=>['Subject Class Assign','Academic','subject_assigns',['class_id|Class|rel|school_classes:name|*','section_id|Section|rel|sections:name','subject_id|Subject|rel|subjects:name|*','employee_id|Teacher|rel|employees:name','session_id|Session|rel|academic_sessions:name','status|Status|select|Active,Inactive']],
 'class-schedules'=>['Class Schedule','Academic','class_schedules',[
   'class_id|Class|rel|school_classes:name|*','section_id|Section|rel|sections:name','subject_id|Subject|rel|subjects:name|*','employee_id|Teacher|rel|employees:name',
   'day|Day|select|Saturday,Sunday,Monday,Tuesday,Wednesday,Thursday,Friday|*','start_time|Start Time|time','end_time|End Time|time','room_no|Room No|text','status|Status|select|Active,Inactive']],
 // ---------- Live class / attachments / homework ----------
 'live-classes'=>['Live Class Room','Live Class','live_classes',[
   'title|Class Title|text||*','class_id|Class|rel|school_classes:name','section_id|Section|rel|sections:name','subject_id|Subject|rel|subjects:name','employee_id|Teacher|rel|employees:name',
   'platform|Platform|select|Zoom,Google Meet,Other','meeting_link|Meeting Link|url||*','meeting_id|Meeting ID|text','password|Meeting Password|text',
   'date|Date|date','start_time|Start Time|time','duration|Duration (minutes)|number','status|Status|select|Scheduled,Live,Completed,Cancelled']],
 'live-class-reports'=>['Live Class Report','Live Class','live_class_reports',['live_class_id|Live Class|rel|live_classes:title|*','student_id|Student|rel|students:name_en','joined_at|Joined At|datetime','left_at|Left At|datetime','duration|Duration (minutes)|number','status|Status|select|Present,Absent']],
 'attachment-types'=>['Attachment Type','Attachments','attachment_types',['name|Type Name|text||*','status|Status|select|Active,Inactive']],
 'attachments'=>['Attachment','Attachments','attachments',[
   'title|Title|text||*','type_id|Attachment Type|rel|attachment_types:name','class_id|Class|rel|school_classes:name','section_id|Section|rel|sections:name','subject_id|Subject|rel|subjects:name',
   'file|File|file','description|Description|textarea','is_published|Published|bool']],
 'homeworks'=>['Homework','Homework','homeworks',[
   'title|Homework Title|text||*','class_id|Class|rel|school_classes:name|*','section_id|Section|rel|sections:name','subject_id|Subject|rel|subjects:name','employee_id|Teacher|rel|employees:name',
   'assign_date|Assign Date|date','submission_date|Submission Date|date','description|Description|rich','attachment|Attachment|file','status|Status|select|Active,Completed']],
 'homework-evaluations'=>['Homework Evaluation','Homework','homework_evaluations',[
   'homework_id|Homework|rel|homeworks:title|*','student_id|Student|rel|students:name_en|*','status|Status|select|Pending,Submitted,Evaluated',
   'marks|Marks|decimal','comment|Comment|textarea','evaluated_by|Evaluated By|text']],

 // ---------- Exam Master ----------
 'exam-terms'=>['Exam Term','Exam','exam_terms',['name|Term Name|text||*','session_id|Session|rel|academic_sessions:name','status|Status|select|Active,Inactive']],
 'exam-halls'=>['Exam Hall','Exam','exam_halls',['name|Hall Name|text||*','room_no|Room No|text','capacity|Capacity|number','status|Status|select|Active,Inactive']],
 'mark-distributions'=>['Mark Distribution','Exam','mark_distributions',[
   'name|Distribution Name|text||*','class_id|Class|rel|school_classes:name','subject_id|Subject|rel|subjects:name',
   'written|Written Marks|decimal','mcq|MCQ Marks|decimal','practical|Practical Marks|decimal','total|Total Marks|decimal','pass_marks|Pass Marks|decimal','status|Status|select|Active,Inactive']],
 'exams'=>['Exam Setup','Exam','exams',[
   'name|Exam Name|text||*','term_id|Exam Term|rel|exam_terms:name','session_id|Session|rel|academic_sessions:name','class_id|Class|rel|school_classes:name',
   'start_date|Start Date|date','end_date|End Date|date','result_published|Publish Result|bool','admit_published|Publish Admit Card|bool','status|Status|select|Upcoming,Ongoing,Completed']],
 'marksheet-templates'=>['Marksheet Template','Exam','marksheet_templates',['name|Template Name|text||*','header_text|Header Text|text','footer_text|Footer Text|text','signature|Signature Image|image','primary_color|Primary Color|text','status|Status|select|Active,Inactive']],
 'exam-schedules'=>['Exam Schedule','Exam','exam_schedules',[
   'exam_id|Exam|rel|exams:name|*','class_id|Class|rel|school_classes:name|*','section_id|Section|rel|sections:name','subject_id|Subject|rel|subjects:name|*','hall_id|Exam Hall|rel|exam_halls:name',
   'date|Exam Date|date||*','start_time|Start Time|time','end_time|End Time|time','status|Status|select|Active,Inactive']],
 'mark-entries'=>['Mark Entry','Exam','mark_entries',[
   'exam_id|Exam|rel|exams:name|*','class_id|Class|rel|school_classes:name|*','section_id|Section|rel|sections:name','subject_id|Subject|rel|subjects:name|*','student_id|Student|rel|students:name_en|*',
   'written|Written|decimal','mcq|MCQ|decimal','practical|Practical|decimal','total|Total|decimal','grade|Grade|text','grade_point|Grade Point|decimal','is_absent|Absent|bool','comment|Comment|text']],
 'grades'=>['Grades Range','Exam','grades',['name|Grade Name|text||*','min_marks|Minimum Marks|decimal||*','max_marks|Maximum Marks|decimal||*','grade_point|Grade Point|decimal||*','remarks|Remarks|text','status|Status|select|Active,Inactive']],
 'exam-positions'=>['Exam Position','Exam','exam_positions',[
   'exam_id|Exam|rel|exams:name|*','class_id|Class|rel|school_classes:name','section_id|Section|rel|sections:name','student_id|Student|rel|students:name_en|*',
   'total_marks|Total Marks|decimal','gpa|GPA|decimal','position|Position / Merit|number','result_status|Result|select|Passed,Failed']],
 // ---------- Online Exam ----------
 'online-exams'=>['Online Exam','Online Exam','online_exams',[
   'title|Exam Title|text||*','class_id|Class|rel|school_classes:name','section_id|Section|rel|sections:name','subject_id|Subject|rel|subjects:name',
   'start_at|Start At|datetime','end_at|End At|datetime','duration|Duration (minutes)|number','total_marks|Total Marks|decimal','pass_marks|Pass Marks|decimal',
   'is_published|Published|bool','status|Status|select|Upcoming,Ongoing,Completed']],
 'question-groups'=>['Question Group','Online Exam','question_groups',['name|Group Name|text||*','subject_id|Subject|rel|subjects:name','description|Description|textarea','status|Status|select|Active,Inactive']],
 'questions'=>['Question Bank','Online Exam','questions',[
   'group_id|Question Group|rel|question_groups:name','online_exam_id|Online Exam|rel|online_exams:title','subject_id|Subject|rel|subjects:name','class_id|Class|rel|school_classes:name',
   'question|Question|textarea||*','type|Question Type|select|MCQ,Written|*',
   'option_a|Option A|text','option_b|Option B|text','option_c|Option C|text','option_d|Option D|text',
   'correct_option|Correct Option|select|A,B,C,D','marks|Marks|decimal','status|Status|select|Active,Inactive']],
 'online-exam-attempts'=>['Online Exam Result','Online Exam','online_exam_attempts',[
   'online_exam_id|Online Exam|rel|online_exams:title|*','student_id|Student|rel|students:name_en|*','started_at|Started At|datetime','submitted_at|Submitted At|datetime',
   'obtained_marks|Obtained Marks|decimal','total_marks|Total Marks|decimal','position|Position|number','status|Status|select|In Progress,Submitted,Evaluated']],
 // ---------- Supervision ----------
 'hostel-categories'=>['Hostel Category','Supervision','hostel_categories',['name|Category Name|text||*','status|Status|select|Active,Inactive']],
 'hostels'=>['Hostel','Supervision','hostels',['name|Hostel Name|text||*','category_id|Category|rel|hostel_categories:name','type|Type|select|Boys,Girls','address|Address|textarea','warden|Warden|text','phone|Phone|text','status|Status|select|Active,Inactive']],
 'hostel-rooms'=>['Hostel Room','Supervision','hostel_rooms',['hostel_id|Hostel|rel|hostels:name|*','room_no|Room No|text||*','floor|Floor|text','capacity|Capacity (Beds)|number','monthly_fee|Monthly Fee|decimal','status|Status|select|Available,Full,Maintenance']],
 'hostel-allocations'=>['Hostel Allocation','Supervision','hostel_allocations',[
   'student_id|Student|rel|students:name_en|*','hostel_id|Hostel|rel|hostels:name|*','room_id|Room|rel|hostel_rooms:room_no','bed_no|Bed No|text',
   'allocation_date|Allocation Date|date','leave_date|Leave Date|date','monthly_fee|Monthly Fee|decimal','status|Status|select|Active,Left']],
 'transport-routes'=>['Transport Route','Supervision','transport_routes',['name|Route Name|text||*','start_point|Start Point|text','end_point|End Point|text','distance|Distance (km)|decimal','monthly_fee|Monthly Fee|decimal','status|Status|select|Active,Inactive']],
 'vehicles'=>['Vehicle','Supervision','vehicles',['name|Vehicle Name|text||*','number_plate|Number Plate|text','type|Vehicle Type|select|Bus,Microbus,Van,Other','capacity|Capacity|number','driver_name|Driver Name|text','driver_phone|Driver Phone|text','status|Status|select|Active,Inactive,Maintenance']],
 'stoppages'=>['Stoppage','Supervision','stoppages',['route_id|Route|rel|transport_routes:name|*','name|Stoppage Name|text||*','pickup_time|Pickup Time|time','drop_time|Drop Time|time','fee|Fee|decimal','status|Status|select|Active,Inactive']],
 'transport-assigns'=>['Transport Assign','Supervision','transport_assigns',['route_id|Route|rel|transport_routes:name|*','vehicle_id|Vehicle|rel|vehicles:name|*','driver_name|Driver Name|text','status|Status|select|Active,Inactive']],
 'transport-allocations'=>['Transport Allocation','Supervision','transport_allocations',[
   'student_id|Student|rel|students:name_en|*','route_id|Route|rel|transport_routes:name|*','vehicle_id|Vehicle|rel|vehicles:name','stoppage_id|Stoppage|rel|stoppages:name',
   'allocation_date|Allocation Date|date','monthly_fee|Monthly Fee|decimal','status|Status|select|Active,Left']],
 // ---------- Attendance ----------
 'attendances'=>['Attendance','Attendance','attendances',[
   'type|Attendance Type|select|Student,Subject,Employee,Exam|*','date|Date|date||*','student_id|Student|rel|students:name_en','employee_id|Employee|rel|employees:name',
   'class_id|Class|rel|school_classes:name','section_id|Section|rel|sections:name','subject_id|Subject|rel|subjects:name','exam_id|Exam|rel|exams:name',
   'status|Status|select|Present,Absent,Late,Leave|*','in_time|In Time|time','out_time|Out Time|time','note|Note|text']],
 // ---------- Library ----------
 'book-categories'=>['Book Category','Library','book_categories',['name|Category Name|text||*','status|Status|select|Active,Inactive']],
 'books'=>['Book','Library','books',[
   'title|Book Title|text||*','author|Author|text','publisher|Publisher|text','isbn|ISBN|text','category_id|Category|rel|book_categories:name',
   'total_copies|Total Copies|number','available_copies|Available Copies|number','rack_no|Rack No|text','price|Price|decimal','image|Cover Image|image','status|Status|select|Active,Inactive']],
 'book-issues'=>['Book Issue / Return','Library','book_issues',[
   'book_id|Book|rel|books:title|*','student_id|Student|rel|students:name_en','employee_id|Employee|rel|employees:name',
   'issue_date|Issue Date|date||*','due_date|Due Date|date','return_date|Return Date|date','fine|Fine Amount|decimal','status|Status|select|Issued,Returned,Overdue']],
 // ---------- Events ----------
 'event-types'=>['Event Type','Events','event_types',['name|Type Name|text||*','status|Status|select|Active,Inactive']],
 'events'=>['Event','Events','events',[
   'title|Event Title|text||*','type_id|Event Type|rel|event_types:name','date|Event Date|date||*','time|Time|time','venue|Venue|text',
   'description|Description|rich','image|Image|image','show_on_website|Show on Website|bool','is_published|Published|bool']],
 // ---------- Communication ----------
 'sms-templates'=>['SMS Template','Communication','message_templates',['name|Template Name|text||*','channel|Channel|hidden','subject|Subject|text','body|Message Body|textarea||*','status|Status|select|Active,Inactive']],
 'email-templates'=>['Email Template','Communication','message_templates',['name|Template Name|text||*','channel|Channel|hidden','subject|Subject|text','body|Message Body|rich||*','status|Status|select|Active,Inactive']],
 'campaigns'=>['Bulk SMS / Email Campaign','Communication','campaigns',[
   'title|Campaign Title|text||*','channel|Channel|select|SMS,Email|*','recipient_type|Recipient Type|select|All Students,Class Students,Parents,Teachers,Employees,Custom|*',
   'class_id|Class|rel|school_classes:name','section_id|Section|rel|sections:name','template_id|Template|rel|message_templates:name',
   'subject|Subject (Email)|text','message|Message|textarea||*','total_recipients|Total Recipients|number','status|Status|select|Queued,Processing,Completed,Failed','sent_at|Sent At|datetime']],
 'campaign-recipients'=>['Campaign Recipient Log','Communication','campaign_recipients',[
   'campaign_id|Campaign|rel|campaigns:title|*','name|Recipient Name|text','phone|Phone|text','email|Email|email',
   'status|Delivery Status|select|Queued,Sent,Failed,Logged','error|Error / Note|text','sent_at|Sent At|datetime']],
 // ---------- Student Accounting ----------
 'offline-payment-types'=>['Offline Payment Type','Student Accounting','offline_payment_types',['name|Type Name (e.g. bKash, Nagad, Bank)|text||*','account_no|Account / Mobile No|text','instruction|Payment Instruction|textarea','status|Status|select|Active,Inactive']],
 'offline-payments'=>['Offline Payment','Student Accounting','offline_payments',[
   'student_id|Student|rel|students:name_en|*','invoice_id|Fee Invoice|rel|fee_invoices:invoice_no','type_id|Payment Type|rel|offline_payment_types:name',
   'amount|Amount|decimal||*','transaction_id|Transaction ID|text','sender_no|Sender Mobile No|text','payment_date|Payment Date|date',
   'attachment|Attachment / Screenshot|file','status|Status|select|Pending,Approved,Rejected','note|Note|textarea']],
 'fee-types'=>['Fees Type','Student Accounting','fee_types',['name|Fees Type Name|text||*','code|Code|text','description|Description|textarea','status|Status|select|Active,Inactive']],
 'fee-groups'=>['Fees Group','Student Accounting','fee_groups',['name|Fees Group Name|text||*','description|Description|textarea','status|Status|select|Active,Inactive']],
 'fee-fines'=>['Fees Fine Setup','Student Accounting','fee_fines',[
   'name|Fine Name|text||*','fee_type_id|Fees Type|rel|fee_types:name','fine_type|Fine Type|select|Fixed,Percentage,Per Day|*',
   'amount|Fine Amount / %|decimal||*','grace_days|Grace Days|number','status|Status|select|Active,Inactive']],
 'fee-allocations'=>['Fees Allocation','Student Accounting','fee_allocations',[
   'fee_group_id|Fees Group|rel|fee_groups:name','fee_type_id|Fees Type|rel|fee_types:name|*','class_id|Class|rel|school_classes:name|*','section_id|Section|rel|sections:name',
   'session_id|Session|rel|academic_sessions:name','amount|Amount|decimal||*','due_date|Due Date|date','month|Month|select|January,February,March,April,May,June,July,August,September,October,November,December,Admission,Annual',
   'status|Status|select|Active,Inactive','note|Note|textarea']],
 'fee-invoices'=>['Fees Invoice','Student Accounting','fee_invoices',[
   'invoice_no|Invoice No|text','student_id|Student|rel|students:name_en|*','fee_type_id|Fees Type|rel|fee_types:name','allocation_id|Allocation|rel|fee_allocations:id',
   'amount|Amount|decimal||*','discount|Discount|decimal','fine|Fine|decimal','total|Total Payable|decimal','paid|Paid|decimal','due|Due|decimal',
   'due_date|Due Date|date','month|Month|text','status|Status|select|Unpaid,Partial,Paid,Overdue','note|Note|textarea']],
 'fee-payments'=>['Fees Payment','Student Accounting','fee_payments',[
   'invoice_id|Fee Invoice|rel|fee_invoices:invoice_no|*','student_id|Student|rel|students:name_en','amount|Amount|decimal||*',
   'payment_date|Payment Date|date','payment_method|Payment Method|select|Cash,Bank,bKash,Nagad,Rocket,Offline','account_id|Account|rel|accounts:name',
   'receipt_no|Receipt No|text','note|Note|textarea','status|Status|select|Completed,Pending,Cancelled']],
 'fee-reminders'=>['Fees Reminder','Student Accounting','fee_reminders',[
   'student_id|Student|rel|students:name_en','invoice_id|Fee Invoice|rel|fee_invoices:invoice_no','channel|Channel|select|SMS,Email,Notice|*',
   'message|Reminder Message|textarea','sent_at|Sent At|datetime','status|Status|select|Queued,Sent,Logged,Failed']],
 // ---------- Office Accounting ----------
 'accounts'=>['Account','Office Accounting','accounts',['name|Account Name|text||*','type|Account Type|select|Cash,Bank,Mobile Banking|*','account_no|Account No|text','bank_name|Bank Name|text','opening_balance|Opening Balance|decimal','balance|Current Balance|decimal','status|Status|select|Active,Inactive']],
 'voucher-heads'=>['Voucher Head','Office Accounting','voucher_heads',['name|Head Name|text||*','type|Type|select|Income,Expense|*','description|Description|textarea','status|Status|select|Active,Inactive']],
 'transactions'=>['Transaction / Voucher','Office Accounting','transactions',[
   'voucher_no|Voucher No|text','type|Type|select|Income,Expense,Deposit|*','head_id|Voucher Head|rel|voucher_heads:name','account_id|Account|rel|accounts:name|*',
   'date|Date|date||*','amount|Amount|decimal||*','description|Description|textarea','attachment|Attachment|file','status|Status|select|Completed,Pending,Cancelled']],
 // ---------- Alumni ----------
 'alumni'=>['Alumni','Alumni','alumni',[
   'student_id|Former Student|rel|students:name_en','name|Name|text||*','passing_year|Passing Year|number','class_id|Last Class|rel|school_classes:name',
   'phone|Phone|text','email|Email|email','occupation|Current Occupation|text','address|Address|textarea','photo|Photo|image','status|Status|select|Active,Inactive']],
 'alumni-events'=>['Alumni Event','Alumni','alumni_events',['title|Event Title|text||*','date|Date|date||*','venue|Venue|text','description|Description|rich','image|Image|image','is_published|Published|bool']],
 // ---------- Settings ----------
 'academic-sessions'=>['Academic Session','Settings','academic_sessions',['name|Session Name (e.g. 2025-2026)|text||*','start_date|Start Date|date','end_date|End Date|date','is_current|Current Session|bool','status|Status|select|Active,Inactive']],
 'translations'=>['Translation','Settings','translations',['key|Translation Key|text||*','en|English|text','bn|Bangla|text','group|Group|text']],
 'custom-fields'=>['Custom Field','Settings','custom_fields',[
   'form_type|Form Type|select|Student,Employee|*','label|Field Label|text||*','field_name|Field Name (slug)|text||*',
   'field_type|Field Type|select|Text,Number,Date,Select,Textarea|*','options|Options (comma separated)|text','is_required|Required|bool','is_visible|Visible|bool','position|Position|number']],
 'login-logs'=>['User Login Log','Settings','login_logs',['user_id|User|rel|users:name','role|Role|text','login_at|Login At|datetime','ip_address|IP Address|text','browser|Browser / Device|text','status|Status|select|Success,Failed']],
];
