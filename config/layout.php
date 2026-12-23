<?php

return [

	// Self
	'self' => [
		'layout' => 'default',   // blank, default
		'rtl'    => false,       // true, false
	],

	// Base Layout
	'js' => [
		'breakpoints' => [
			'sm'  => 576,
			'md'  => 768,
			'lg'  => 992,
			'xl'  => 1200,
			'xxl' => 1200
		],
		'colors' => [
			'theme' => [
				'base' => [
					'white'     => '#ffffff',
					'primary'   => '#6993FF',
					'secondary' => '#E5EAEE',
					'success'   => '#1BC5BD',
					'info'      => '#8950FC',
					'warning'   => '#FFA800',
					'danger'    => '#F64E60',
					'light'     => '#F3F6F9',
					'dark'      => '#212121'
				],
				'light' => [
					'white'     => '#ffffff',
					'primary'   => '#E1E9FF',
					'secondary' => '#ECF0F3',
					'success'   => '#C9F7F5',
					'info'      => '#EEE5FF',
					'warning'   => '#FFF4DE',
					'danger'    => '#FFE2E5',
					'light'     => '#F3F6F9',
					'dark'      => '#D6D6E0'
				],
				'inverse' => [
					'white'     => '#ffffff',
					'primary'   => '#ffffff',
					'secondary' => '#212121',
					'success'   => '#ffffff',
					'info'      => '#ffffff',
					'warning'   => '#ffffff',
					'danger'    => '#ffffff',
					'light'     => '#464E5F',
					'dark'      => '#ffffff'
				]
			],
			'gray' => [
				'gray-100' => '#F3F6F9',
				'gray-200' => '#ECF0F3',
				'gray-300' => '#E5EAEE',
				'gray-400' => '#D6D6E0',
				'gray-500' => '#B5B5C3',
				'gray-600' => '#80808F',
				'gray-700' => '#464E5F',
				'gray-800' => '#1B283F',
				'gray-900' => '#212121'
			]
		],
		'font-family' => 'Inter'
	],

	// Page loader
	'page-loader' => [
		'type' => ''  // default, spinner-message, spinner-logo
	],

	// Header
	'header' => [
		'self' => [
			'display' => true,
			'width'   => 'fluid',   // fixed, fluid
			'theme'   => 'grey',    // light, dark
			'fixed'   => [
				'desktop' => true,
				'mobile'  => true
			]
		],

		'menu' => [
			'self' => [
				'display'    => true,
				'layout'     => 'default',   // tab, default
				'root-arrow' => false,       // true, false
			],

			'desktop' => [
				'arrow'   => true,
				'toggle'  => 'click',
				'submenu' => [
					'theme' => 'light',
					'arrow' => true,
				]
			],

			'mobile' => [
				'submenu' => [
					'theme'     => 'dark',
					'accordion' => true
				],
			],
		]
	],

	// Subheader
	'subheader' => [
		'display'     => false,
		'displayDesc' => true,
		'layout'      => 'subheader-v1',
		'fixed'       => true,
		'width'       => 'fluid',          // fixed, fluid
		'clear'       => false,
		'layouts'     => [
			'subheader-v1' => 'Subheader v1',
			'subheader-v2' => 'Subheader v2',
			'subheader-v3' => 'Subheader v3',
			'subheader-v4' => 'Subheader v4',
		],
		'style' => 'solid'  // transparent, solid. can be transparent only if 'fixed' => false
	],

	// Content
	'content' => [
		'width'    => 'fluid',   // fluid, fixed
		'extended' => false,     // true, false
	],

	// Brand
	'brand' => [
		'self' => [
			'theme' => 'grey'  // light, dark
		]
	],

	// Aside
	'aside' => [
		'self' => [
			'theme'    => 'grey',   // light, dark
			'display'  => true,
			'fixed'    => true,
			'minimize' => [
				'toggle'  => false,   // allow toggle
				'default' => false    // default state
			]
		],

		'menu' => [
			'dropdown' => false,   // ok
			'scroll'   => false,   // ok
			'submenu'  => [
				'accordion' => true,   // true, false
				'dropdown'  => [
					'arrow'         => true,
					'hover-timeout' => 500    // in milliseconds
				]
			]
		]
	],

	// Footer
	'footer' => [
		'width' => 'fluid',   // fluid, fixed
		'fixed' => false
	],

	// Extras
	'extras' => [

		// Search
		'search' => [
			'display'   => true,
			'layout'    => 'dropdown',   // offcanvas, dropdown
			'offcanvas' => [
				'direction' => 'right'
			],
		],

		// Notifications
		'notifications' => [
			'display'  => true,
			'layout'   => 'dropdown',   // offcanvas, dropdown
			'dropdown' => [
				'style' => 'dark'  // light|dark
			],
			'offcanvas' => [
				'direction' => 'right'
			]
		],

		// Chats
		'chats' => [
			'display'  => true,
			'layout'   => 'dropdown',   // offcanvas, dropdown
			'dropdown' => [
				'style' => 'dark'  // light|dark
			],
			'offcanvas' => [
				'direction' => 'right'
			]
		],

		// Schedule
		'schedule' => [
			'display'  => true,
			'layout'   => 'dropdown',   // offcanvas, dropdown
			'dropdown' => [
				'style' => 'dark'  // light|dark
			],
			'offcanvas' => [
				'direction' => 'right'
			]
		],

		// Quick Actions
		'quick-actions' => [
			'display'  => true,
			'layout'   => 'dropdown',   // offcanvas, dropdown
			'dropdown' => [
				'style' => 'dark'  // light|dark
			],
			'offcanvas' => [
				'direction' => 'right'
			]
		],

		// User
		'user' => [
			'display'  => true,
			'layout'   => 'dropdown',   // offcanvas, dropdown
			'dropdown' => [
				'style' => 'light'  // light|dark
			],
			'offcanvas' => [
				'direction' => 'right'
			]
		],

		// Languages
		'languages' => [
			'display' => true
		],

		// Cart
		'cart' => [
			'display'  => true,
			'dropdown' => [
				'style' => 'dark'  // light|dark
			]
		],

		// Quick Panel
		'quick-panel' => [
			'display'   => true,
			'offcanvas' => [
				'direction' => 'right'
			]
		],

		// Chat
		'chat' => [
			'display' => true,
		],

		// Page Toolbar
		'toolbar' => [
			'display' => false
		],

		// Scrolltop
		'scrolltop' => [
			'display' => true
		]
	],

	// Demo Assets
	'resources' => [
		'favicon' => 'media/img/logo/favicon.ico',
		'fonts'   => [
			'google' => [
				'families' => [
					'Inter:300,400,500,600,700'
				]
			]
		],
		'css' => [
			'plugins/global/plugins.bundle.css',
			'plugins/custom/prismjs/prismjs.bundle.css',
			'css/style.bundle.css',
		],
		'js' => [
			'plugins/global/plugins.bundle.js',
			'plugins/custom/prismjs/prismjs.bundle.js',
			'js/scripts.bundle.js',
		],
	],

	// Page CSS and JS
	'pages' => [
		// Login
		'login' => [
			'css' => [
				'/css/pages/auth/login.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/pages/auth/login.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'change-password' => [
			'css' => [
				'/css/pages/auth/change-password.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/pages/auth/change-password.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'forgot-password' => [
			'css' => [
				'/css/pages/auth/forgot-password.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/pages/auth/forgot-password.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

		// Dashboard
		'dashboard' => [
			'css' => [
				'/css/pages/dashboard/talent-pool.css' . '?time=' . date("YmdHisv"),
				'/css/pages/dashboard/recent-jobs.css' . '?time=' . date("YmdHisv"),
				'/css/pages/dashboard/schedule.css' . '?time=' . date("YmdHisv"),
				'/css/pages/dashboard/channels.css' . '?time=' . date("YmdHisv"),
				'/css/components/schedule.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/dashboard/dashboard.js' . '?time=' . date("YmdHisv"),
					'/js/components/reschedule.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

		// Candidate
		'candidate-management' => [
			'css' => [
				'/css/components/schedule.css' . '?time=' . date("YmdHisv"),
            ],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/candidate-management.js' . '?time=' . date("YmdHisv"),
					'/js/components/blacklist-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/reject-candidate-apply.js' . '?time=' . date("YmdHisv"),
					'/js/components/shortlist-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/apply-history.js' . '?time=' . date("YmdHisv"),
					'/js/components/candidate-match.js' . '?time=' . date("YmdHisv"),
					'/js/components/schedule.js' . '?time=' . date("YmdHisv"),
					'/js/components/assign-to-fptk.js' . '?time=' . date("YmdHisv"),
					'/js/components/stage-history.js' . '?time=' . date("YmdHisv"),
					'/js/components/view-attachment.js' . '?time=' . date("YmdHisv"),
					'/js/components/scoring-result-simple.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'candidate-shortlisted' => [
			'css' => [
				'/css/components/schedule.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/candidate-shortlist.js' . '?time=' . date("YmdHisv"),
					'/js/components/schedule.js' . '?time=' . date("YmdHisv"),
					// '/js/components/lock-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/blacklist-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/reject-candidate-apply.js' . '?time=' . date("YmdHisv"),
					'/js/components/shortlist-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/apply-history.js' . '?time=' . date("YmdHisv"),
					'/js/components/assign-to-fptk.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'candidate-rejected' => [
			'css' => [
				'/css/components/schedule.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/candidate-rejected.js' . '?time=' . date("YmdHisv"),
					'/js/components/blacklist-candidate.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'candidate-locked' => [
			'css' => [
				'/css/components/schedule.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/candidate-lock.js' . '?time=' . date("YmdHisv"),
					'/js/components/schedule.js' . '?time=' . date("YmdHisv"),
					'/js/components/lock-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/blacklist-candidate.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'candidate-blacklisted' => [
			'css' => [],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/candidate-blacklisted.js' . '?time=' . date("YmdHisv"),
					'/js/components/blacklist-candidate.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'candidate-pool' => [
			'css' => [
				'/css/components/schedule.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/candidate-pool.js' . '?time=' . date("YmdHisv"),
					'/js/components/schedule.js' . '?time=' . date("YmdHisv"),
					// '/js/components/lock-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/blacklist-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/reject-candidate-apply.js' . '?time=' . date("YmdHisv"),
					// '/js/components/offer-candidate.js' . '?time=' . date("YmdHisv"),
					// '/js/components/shortlist-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/apply-history.js' . '?time=' . date("YmdHisv"),
					'/js/components/assign-to-fptk.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'candidate-terminated' => [
			'css' => [
				'/css/components/schedule.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/candidate-terminated.js' . '?time=' . date("YmdHisv"),
					'/js/components/schedule.js' . '?time=' . date("YmdHisv"),
					'/js/components/lock-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/blacklist-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/reject-candidate-apply.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'candidate-offered' => [
			'css' => [
				'/css/components/schedule.css' . '?time=' . date("YmdHisv"),
			],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/candidate-offered.js' . '?time=' . date("YmdHisv"),
					'/js/components/schedule.js' . '?time=' . date("YmdHisv"),
					'/js/components/reject-candidate-apply.js' . '?time=' . date("YmdHisv"),
					'/js/components/shortlist-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/lock-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/blacklist-candidate.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'candidate-explore' => [
			'css' => [
				'/css/pages/candidate/candidate-explore.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/candidate-explore.js' . '?time=' . date("YmdHisv"),
					'/js/components/shortlist-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/offer-candidate.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'vacancy-detail' => [
			'css' => [
				'/css/components/schedule.css' . '?time=' . date("YmdHisv"),
				'/css/pages/candidate/vacancy-detail.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/vacancy-detail.js' . '?time=' . date("YmdHisv"),
					// '/js/components/add-test-case.js' . '?time=' . date("YmdHisv"),
					'/js/components/schedule.js' . '?time=' . date("YmdHisv"),
					'/js/components/reject-candidate-apply.js' . '?time=' . date("YmdHisv"),
					'/js/components/shortlist-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/lock-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/blacklist-candidate.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'vacancy-edit' => [
			'css' => [
				'/css/pages/candidate/vacancy-edit.css' . '?time=' . date("YmdHisv"),
			],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/vacancy-edit.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'apply-for-applicants' => [
			'css' => [
				'/css/components/schedule.css' . '?time=' . date("YmdHisv"),
				'/css/components/apply_candidate.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/apply-for-applicants.js' . '?time=' . date("YmdHisv"),
					// '/js/components/schedule.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'candidate-profile' => [
			'css' => [
				'/css/pages/candidate/profile.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/candidate-profile.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'candidate-profile-no-login' => [
			'css' => [
				'/css/pages/candidate/profile.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/pages/candidate/candidate-profile-no-login.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'upload-resume' => [
			'css' => [
				'/css/pages/candidate/candidate-information.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/upload-resume.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'candidate-information' => [
			'css' => [
				'/css/pages/candidate/candidate-information.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/pages/candidate/resume-no-login.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'candidate-application-form' => [
			'css' => [
				'/css/pages/candidate/candidate-application-form.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/pages/candidate/caf-no-login.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/caf-personal-details.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/caf-family-details.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/caf-education-background.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/caf-training-courses.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/caf-skills.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/caf-employment-history.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/caf-english-test.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/caf-vacancy-details.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/caf-social-other-activities.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/caf-references.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/caf-sign.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'candidate-application-pdf' => [
			'css' => [],
			'js' => [
				'head' => [],
				'body' => [
					'/js/pages/candidate/caf-preview.js' . '?time=' . date("YmdHisv"),
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

		// Job
		'job-posting' => [
			'css' => [
				'/css/pages/job/job-posting.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/job/posting/job-post.js' . '?time=' . date("YmdHisv"),
				],
			],

		],
		'job-management' => [
			'css' => [],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/job/management/list-job.js' . '?time=' . date("YmdHisv"),
					'/js/components/extend-expiration.js' . '?time=' . date("YmdHisv"),
					'/js/components/simple-job-detail.js' . '?time=' . date("YmdHisv"),
				],
			],

		],
		'job-requisition-form' => [
			'css' => [
				'/css/pages/job/job-posting.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/job/requisition/job-requisition-form.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'job-requisition-list' => [
			'css' => [],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/job/requisition/job-requisition-list.js' . '?time=' . date("YmdHisv"),
					'/js/components/approval-history.js' . '?time=' . date("YmdHisv"),
					'/js/components/view-trf.js' . '?time=' . date("YmdHisv"),
					'/js/components/view-fptk-evaluation.js' . '?time=' . date("YmdHisv"),
					'/js/components/simple-job-detail.js' . '?time=' . date("YmdHisv"),
				],
			],

		],
		'job-requisition-form-user' => [
			'css' => [
				'/css/pages/job/job-posting.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/pages/job/requisition/job-requisition-form-user.js',
				],
			],

		],
		'job-requisition-detail' => [
			'css' => [
				'/css/pages/job/job-posting.css' . '?time=' . date("YmdHisv"),
				'/css/pages/job/job-requisition-detail.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/job/requisition/job-requisition-detail.js' . '?time=' . date("YmdHisv"),
					'/js/components/view-trf.js' . '?time=' . date("YmdHisv"),
				],
			],

		],
		'job-requisition-form-approve' => [
			'css' => [
				'/css/pages/job/job-requisition-form-user.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/job/requisition/job-requisition-form-approve.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'job-requisition-form-approve-no-login' => [
			'css' => [
				'/css/pages/job/job-requisition-form-user.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/pages/job/requisition/job-requisition-form-approve-no-login.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'job-requisition-evaluation-form' => [
			'css' => [
				'/css/pages/job/job-posting.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/job/requisition/job-requisition-evaluation-form.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'job-internship' => [
			'css' => [],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/job/internship/job-internship.js' . '?time=' . date("YmdHisv"),
					'/js/components/approval-history.js' . '?time=' . date("YmdHisv"),
					// '/js/components/view-trf.js' . '?time=' . date("YmdHisv"),
					// '/js/components/view-fptk-evaluation.js' . '?time=' . date("YmdHisv"),
					'/js/components/simple-job-detail.js' . '?time=' . date("YmdHisv"),
				],
			],

		],
		'job-internship-form' => [
			'css' => [
				'/css/pages/job/job-posting.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/job/internship/job-internship-form.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'job-master' => [
			'css' => [],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/job/master/list-job.js' . '?time=' . date("YmdHisv"),
					'/js/components/simple-job-detail.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'job-master-form' => [
			'css' => [
				'/css/pages/job/job-posting.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/job/master/job-master-form.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'job-master-edit' => [
			'css' => [
				'/css/pages/job/job-posting.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/job/master/job-master-edit.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

		// Process
		'test-bidang-kerja'  => [
			'css' => [
				'/css/components/schedule.css' . '?time=' . date("YmdHisv"),
				'/css/components/update-result.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/test-bidang-kerja.js' . '?time=' . date("YmdHisv"),
					'/js/components/schedule.js' . '?time=' . date("YmdHisv"),
					'/js/components/reschedule.js' . '?time=' . date("YmdHisv"),
					'/js/components/process/update-result-test-bidang-kerja.js' . '?time=' . date("YmdHisv"),
					'/js/components/stage-history.js' . '?time=' . date("YmdHisv"),
					'/js/components/view-attachment.js' . '?time=' . date("YmdHisv"),
					'/js/components/scoring-result-simple.js' . '?time=' . date("YmdHisv"),
					'/js/components/hire-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/blacklist-candidate.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'psikotest' => [
			'css' => [
				'/css/components/schedule.css' . '?time=' . date("YmdHisv"),
				'/css/components/update-result.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/psikotest.js' . '?time=' . date("YmdHisv"),
					'/js/components/schedule.js' . '?time=' . date("YmdHisv"),
					'/js/components/reschedule.js' . '?time=' . date("YmdHisv"),
					'/js/components/update-result.js' . '?time=' . date("YmdHisv"),
					// '/js/components/process/update-result-psikotest.js' . '?time=' . date("YmdHisv"),
					'/js/components/stage-history.js' . '?time=' . date("YmdHisv"),
					'/js/components/view-attachment.js' . '?time=' . date("YmdHisv"),
					'/js/components/scoring-result-simple.js' . '?time=' . date("YmdHisv"),
					'/js/components/hire-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/blacklist-candidate.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'background-check'  => [
			'css' => [
				'/css/components/schedule.css' . '?time=' . date("YmdHisv"),
				'/css/components/update-result.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/background-check.js' . '?time=' . date("YmdHisv"),
					'/js/components/schedule.js' . '?time=' . date("YmdHisv"),
					'/js/components/reschedule.js' . '?time=' . date("YmdHisv"),
					'/js/components/process/update-result-background-check.js' . '?time=' . date("YmdHisv"),
					'/js/components/stage-history.js' . '?time=' . date("YmdHisv"),
					'/js/components/view-attachment.js' . '?time=' . date("YmdHisv"),
					'/js/components/scoring-result-simple.js' . '?time=' . date("YmdHisv"),
					'/js/components/hire-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/blacklist-candidate.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'nego-gaji'  => [
			'css' => [
				'/css/components/schedule.css' . '?time=' . date("YmdHisv"),
				'/css/components/update-result.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/nego-gaji.js' . '?time=' . date("YmdHisv"),
					'/js/components/schedule.js' . '?time=' . date("YmdHisv"),
					'/js/components/reschedule.js' . '?time=' . date("YmdHisv"),
					'/js/components/process/update-result-nego-gaji.js' . '?time=' . date("YmdHisv"),
					'/js/components/stage-history.js' . '?time=' . date("YmdHisv"),
					'/js/components/view-attachment.js' . '?time=' . date("YmdHisv"),
					'/js/components/scoring-result-simple.js' . '?time=' . date("YmdHisv"),
					'/js/components/hire-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/blacklist-candidate.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'mcu'  => [
			'css' => [
				'/css/components/schedule.css' . '?time=' . date("YmdHisv"),
				'/css/components/update-result.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/mcu.js' . '?time=' . date("YmdHisv"),
					'/js/components/schedule.js' . '?time=' . date("YmdHisv"),
					'/js/components/reschedule.js' . '?time=' . date("YmdHisv"),
					// '/js/components/process/update-result-mcu.js' . '?time=' . date("YmdHisv"),
					'/js/components/update-result.js' . '?time=' . date("YmdHisv"),
					'/js/components/stage-history.js' . '?time=' . date("YmdHisv"),
					'/js/components/view-attachment.js' . '?time=' . date("YmdHisv"),
					'/js/components/scoring-result-simple.js' . '?time=' . date("YmdHisv"),
					'/js/components/hire-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/blacklist-candidate.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'interview' => [
			'css' => [
				'/css/components/schedule.css' . '?time=' . date("YmdHisv"),
				'/css/components/update-result.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/components/set-test-case.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/interview.js' . '?time=' . date("YmdHisv"),
					'/js/components/schedule.js' . '?time=' . date("YmdHisv"),
					'/js/components/reschedule.js' . '?time=' . date("YmdHisv"),
					'/js/components/update-result.js' . '?time=' . date("YmdHisv"),
					'/js/components/stage-history.js' . '?time=' . date("YmdHisv"),
					'/js/components/view-attachment.js' . '?time=' . date("YmdHisv"),
					'/js/components/scoring-result-simple.js' . '?time=' . date("YmdHisv"),
					'/js/components/hire-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/blacklist-candidate.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

		'candidate-scoring' => [
			'css' => [
				'/css/pages/candidate/profile.css' . '?time=' . date("YmdHisv"),
				'/css/pages/process/candidate-scoring.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/candidate-scoring.js' . '?time=' . date("YmdHisv"),
					'/js/pages/candidate/candidate-profile.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'candidate-scoring-form' => [
			'css' => [
				'/css/pages/process/candidate-scoring-form.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/candidate-scoring-form.js' . '?time=' . date("YmdHisv"),
					'/js/components/update-result-scoring.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'candidate-scoring-form-no-login' => [
			'css' => [
				'/css/pages/process/candidate-scoring-form.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/pages/process/candidate-scoring-no-login.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'candidate-scoring-form-create' => [
			'css' => [
				'/css/pages/process/candidate-scoring-form.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/candidate-scoring-form-create.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'candidate-scoring-form-edit' => [
			'css' => [
				'/css/pages/process/candidate-scoring-form.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/candidate-scoring-form-edit.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'candidate-scoring-result' => [
			'css' => [
				'/css/pages/process/candidate-scoring-form.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/candidate-scoring-result.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'offering-letter-scoring-preview' => [
			'css' => [],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/offering-letter-scoring-preview.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'offering-letter' => [
			'css' => [],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/offering-letter.js' . '?time=' . date("YmdHisv"),
					'/js/components/hire-candidate.js' . '?time=' . date("YmdHisv"),
					'/js/components/reject-candidate-process.js' . '?time=' . date("YmdHisv"),
					'/js/components/privy-notif.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'offering-letter-view' => [
			'css' => [],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/offering-letter-view.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'offering-letter-form' => [
			'css' => [
				'/css/pages/process/offering-letter-form.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/offering-letter-form.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'offering-letter-form-edit' => [
			'css' => [
				'/css/pages/process/offering-letter-form.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/offering-letter-form-edit.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'offering-letter-candidate-file' => [
			'css' => [
				'/css/pages/process/offering-letter-candidate-file.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/offering-letter-candidate-file.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'offering-letter-upload-document' => [
			'css' => [
				'/css/pages/process/offering-letter-upload-document.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/pages/process/offering-letter-upload-document.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'offering-letter-upload-document-alt' => [
			'css' => [
				'/css/pages/process/offering-letter-upload-document.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/pages/process/offering-letter-upload-document-alt.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'offering-letter-sign' => [
			'css' => [
				'/css/pages/process/offering-letter-sign.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/pages/process/offering-letter-sign.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'onboarding' => [
			'css' => [],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/onboarding.js' . '?time=' . date("YmdHisv"),
					'/js/components/reject-candidate-process.js' . '?time=' . date("YmdHisv"),
					'/js/components/blacklist-candidate.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'offering-letter-form-approval' => [
			'css' => [
				'/css/pages/process/offering-letter-approval.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/offering-letter-form-approval.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
        'complete-data-talenta' => [
			'css' => [
                '/css/pages/candidate/candidate-information.css' . '?time=' . date("YmdHisv"),
                //'/css/pages/process/complete-data-talenta.css' . '?time=' . date("YmdHisv"),
            ],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/complete-data-talenta.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
        'send-data-talenta' => [
			'css' => [
                '/css/pages/candidate/candidate-information.css' . '?time=' . date("YmdHisv"),
                //'/css/pages/process/complete-data-talenta.css' . '?time=' . date("YmdHisv"),
            ],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/process/send-data-talenta.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

		// analytics
		'summary' => [
			'css' => [
				'/css/pages/analytics/summary.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/summary.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'job-report' => [
			'css' => [
				// '/css/pages/analytics/job-report.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/job-report.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'vacancy-report' => [
			'css' => [
				// '/css/pages/analytics/vacancy-report.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/vacancy-report.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'candidate-report' => [
			'css' => [
				// '/css/pages/analytics/candidate-report.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/candidate-report.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'recruitment-report' => [
			'css' => [
				// '/css/pages/analytics/recruitment-report.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/recruitment-report.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'process-report' => [
			'css' => [
				// '/css/pages/analytics/process-report.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/process-report.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'data-candidate-report' => [
			'css' => [
				'/css/pages/analytics/tables.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/candidate-report.js' . '?time=' . date("YmdHisv"),
					// '/js/components/analytics/filter-data-kandidat.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'man-power-report' => [
			'css' => [
				'/css/pages/analytics/tables.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/man-power.js' . '?time=' . date("YmdHisv"),
					// '/js/components/analytics/filter-man-power.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'statistik-candidate-report' => [
			'css' => [
				'/css/pages/analytics/tables.css' . '?time=' . date("YmdHisv"),
				'/css/pages/analytics/summary.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/statistik-candidate.js' . '?time=' . date("YmdHisv"),
					// '/js/components/analytics/filter-statistik-kandidat.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'sourcing-channel-report' => [
			'css' => [
				'/css/pages/analytics/tables.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/sourcing-channel.js' . '?time=' . date("YmdHisv"),
					// '/js/components/analytics/filter-sourcing-channel.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'hasil-seleksi-keseluruhan-report' => [
			'css' => [
				'/css/pages/analytics/tables.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/hasil-seleksi-keseluruhan.js' . '?time=' . date("YmdHisv"),
					// '/js/components/analytics/filter-seleksi-keseluruhan.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'hasil-test-bidang-kerja-report' => [
			'css' => [
				'/css/pages/analytics/tables.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/hasil-test-bidang-kerja.js' . '?time=' . date("YmdHisv"),
					// '/js/components/analytics/filter-test-bidang-kerja.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'hasil-psikotest-report' => [
			'css' => [
				'/css/pages/analytics/tables.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/hasil-psikotest.js' . '?time=' . date("YmdHisv"),
					// '/js/components/analytics/filter-psikotest.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'hasil-interview-report' => [
			'css' => [
				'/css/pages/analytics/tables.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/hasil-interview.js' . '?time=' . date("YmdHisv"),
					// '/js/components/analytics/filter-interview.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'hasil-negosiasi-gaji-report' => [
			'css' => [
				'/css/pages/analytics/tables.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/hasil-negosiasi-gaji.js' . '?time=' . date("YmdHisv"),
					// '/js/components/analytics/filter-negosiasi-gaji.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'hasil-background-check-report' => [
			'css' => [
				'/css/pages/analytics/tables.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/hasil-background-check.js' . '?time=' . date("YmdHisv"),
					// '/js/components/analytics/filter-background-check.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'hasil-mcu-report' => [
			'css' => [
				'/css/pages/analytics/tables.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/hasil-mcu.js' . '?time=' . date("YmdHisv"),
					// '/js/components/analytics/filter-mcu.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'penerimaan-karyawan-report' => [
			'css' => [
				'/css/pages/analytics/tables.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/hasil-penerimaan-karyawan.js' . '?time=' . date("YmdHisv"),
					// '/js/components/analytics/filter-penerimaan-karyawan.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
        'sla-karyawan' => [
			'css' => [
				'/css/pages/analytics/tables.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/sla-karyawan.js' . '?time=' . date("YmdHisv")
				],
			],
		],
		'sla-pemenuhan-karyawan' => [
			'css' => [
				'/css/pages/analytics/tables.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/sla-pemenuhan-karyawan.js' . '?time=' . date("YmdHisv"),
					// '/js/components/analytics/filter-pemenuhan-karyawan.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'rekap-sla-pemenuhan-karyawan' => [
			'css' => [
				'/css/pages/analytics/tables.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/rekap-sla-pemenuhan-karyawan.js' . '?time=' . date("YmdHisv"),
					// '/js/components/analytics/filter-sla-pemenuhan-karyawan.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'evaluasi-proses-rekrutmen-rekap' => [
			'css' => [
				'/css/pages/analytics/tables.css' . '?time=' . date("YmdHisv"),
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/analytics/evaluasi-proses-rekrutmen.js' . '?time=' . date("YmdHisv"),
					// '/js/components/analytics/filter-evaluasi-proses-rekrutmen.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

		// 'standar-aktual-mpp-report' => [
		// 	'css' => [],
		// 	'js' => [
		// 		'head' => [],
		// 		'body' => [
		// 			'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
		// 		],
		// 	],
		// ],

		// 'ratio-konversi-rate-report' => [
		// 	'css' => [],
		// 	'js' => [
		// 		'head' => [],
		// 		'body' => [
		// 			'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
		// 		],
		// 	],
		// ],

		//about
		'about' => [
			'css' => [
				'/css/pages/about/company.css' . '?time=' . date("YmdHisv"),
			],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/about/company.js' . '?time=' . date("YmdHisv"),
					'/js/pages/about/about.js' . '?time=' . date("YmdHisv"),
					'/js/pages/about/location.js' . '?time=' . date("YmdHisv"),
					'/js/pages/about/user.js' . '?time=' . date("YmdHisv"),
					'/js/pages/about/bod.js' . '?time=' . date("YmdHisv"),
					'/js/pages/about/testimony.js' . '?time=' . date("YmdHisv"),
					'/js/pages/about/department.js' . '?time=' . date("YmdHisv"),
					'/js/pages/about/wa-template.js' . '?time=' . date("YmdHisv"),
					'/js/pages/about/candidate-scoring.js' . '?time=' . date("YmdHisv"),
					'/js/pages/about/careersite-content.js' . '?time=' . date("YmdHisv"),
					'/js/pages/about/remuneration.js' . '?time=' . date("YmdHisv"),
					'/js/components/user-access.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

		'department' => [
			'css' => [
				'/css/pages/about/company.css' . '?time=' . date("YmdHisv"),
			],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/master/department.js' . '?time=' . date("YmdHisv"),
					// '/js/pages/master/master-data.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

		'level' => [
			'css' => [
				'/css/pages/about/company.css' . '?time=' . date("YmdHisv"),
			],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/master/level.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

		'status' => [
			'css' => [
				'/css/pages/about/company.css' . '?time=' . date("YmdHisv"),
			],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/master/status.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

		'major' => [
			'css' => [
				'/css/pages/about/company.css' . '?time=' . date("YmdHisv"),
			],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/master/major.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

		'hospital' => [
			'css' => [
				'/css/pages/about/company.css' . '?time=' . date("YmdHisv"),
			],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/master/hospital.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

		'branch' => [
			'css' => [
				'/css/pages/about/company.css' . '?time=' . date("YmdHisv"),
			],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/master/branch.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

		'city' => [
			'css' => [
				'/css/pages/about/company.css' . '?time=' . date("YmdHisv"),
			],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/master/city.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

        'holiday' => [
			'css' => [
				'/css/pages/about/company.css' . '?time=' . date("YmdHisv"),
			],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/master/holiday.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

		'assessment' => [
			'css' => [
				'/css/pages/about/company.css' . '?time=' . date("YmdHisv"),
			],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/master/assessment.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

		// table-master
		'table-master' => [
			'css' => [],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/master/table-master.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

		'user-management' => [
			'css' => [],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/components/user-access.js' . '?time=' . date("YmdHisv"),
					'/js/pages/about/user.js' . '?time=' . date("YmdHisv"),
					'/js/pages/setting/user-management.js' . '?time=' . date("YmdHisv"),
				],
			],
		],
		'mpp' => [
			'css' => [
				'/css/pages/analytics/tables.css' . '?time=' . date("YmdHisv"),
			],
			'js'  => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/setting/mpp.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

		// misc
		// calendar
		'calendar' => [
            'css' => [
                '/css/components/schedule.css' . '?time=' . date("YmdHisv"),
                '/css/pages/misc/calendar.css' . '?time=' . date("YmdHisv")
            ],
            'js' => [
                'head' => [],
                'body' => [
                    '/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
                    '/js/pages/misc/calendar.js' . '?time=' . date("YmdHisv"),
                    '/js/components/reschedule.js' . '?time=' . date("YmdHisv"),
                ],
            ],
        ],

		// chat
		'chat' => [
			'css' => [
				'/css/pages/misc/chat.css' . '?time=' . date("YmdHisv")
			],
			'js' => [
				'head' => [],
				'body' => [
					'/js/layout/default-page.js' . '?time=' . date("YmdHisv"),
					'/js/pages/misc/chat.js' . '?time=' . date("YmdHisv"),
				],
			],
		],

	]

];
