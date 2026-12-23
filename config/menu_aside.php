<?php
// Aside menu
return [

	'items' => [
		// Dashboard
		[
			'title'       => 'Dashboard',
			'root'        => true,
			'icon'        => 'media/svg/aside-menu/dashboard.svg',   // or can be 'flaticon-home' or any flaticon-*
			'flag_active' => '/',
			'page'        => '/',
			'new-tab'     => false,
			'single'      => true,
		],

		// Job
		[
			'title'       => 'Job Posting',
			'icon'        => 'media/svg/aside-menu/job.svg',
			'bullet'      => 'dot',
			'root'        => true,
			'flag_active' => 'job/management',
			'page'        => '/job/management',
			'new-tab'     => false,
			'single'      => true,
			// 'submenu' => [
			//     [
			//         'title'       => 'Job Management',
			//         'flag_active' => 'job/management',
			//         'page'        => '/job/management',
			//     ],
			//     [
			//         'title'       => 'Job Posting',
			//         'flag_active' => 'job/posting',
			//         'page'        => '/job/posting',
			//     ],
			//     [
			//         'title'       => 'Job Requisition',
			//         'flag_active' => 'job/requisition',
			//         'page'        => '/job/requisition',
			//     ]
			// ]
		],

		// Candidate
		[
			'title'   => 'Candidate',
			'icon'    => 'media/svg/aside-menu/candidates.svg',
			'bullet'  => 'dot',
			'root'    => true,
			'submenu' => [
				[
					'title'       => 'Candidate Management',
					'flag_active' => 'candidate/management',
					'page'        => '/candidate/management',
				],
				[
					'title'       => 'Candidate Shortlisted',
					'flag_active' => 'candidate/shortlisted',
					'page'        => '/candidate/shortlisted',
				],
				[
					'title'       => 'Candidate Rejected',
					'flag_active' => 'candidate/rejected',
					'page'        => '/candidate/rejected',
				],
				[
					'title'       => 'Candidate Locked',
					'flag_active' => 'candidate/locked',
					'page'        => '/candidate/locked',
				],
				[
					'title'       => 'Candidate Blacklisted',
					'flag_active' => 'candidate/blacklisted',
					'page'        => '/candidate/blacklisted',
				],
			]
		],



		// Process
		[
			'title'   => 'Process',
			'icon'    => 'media/svg/aside-menu/process.svg',
			'bullet'  => 'dot',
			'root'    => true,
			'submenu' => [
				[
					'title'       => 'Interview',
					'flag_active' => 'process/interview',
					'page'        => '/process/interview',
				],
				[
					'title'       => 'Offering Letter',
					'flag_active' => 'process/offering-letter',
					'page'        => '/process/offering-letter',
				],
				[
					'title'       => 'Onboarding',
					'flag_active' => 'process/onboarding',
					'page'        => '/process/onboarding',
				]
			]
		],

		// Report
		[
			'title'       => 'Analytics',
			'icon'        => 'media/svg/aside-menu/analytics.svg',
			'bullet'      => 'dot',
			'root'        => true,
			'flag_active' => 'analytics',
			'page'        => '/analytics',
			'new-tab'     => false,
			'single'      => true,
		],

		// About Section
		[
			'section' => 'About',
		],

		// Company
		[
			'title'       => 'My Company',
			'icon'        => 'media/svg/aside-menu/company.svg',
			'bullet'      => 'dot',
			'root'        => true,
			'flag_active' => 'about',
			'page'        => '/about',
			'new-tab'     => false,
			'single'      => true,
		]
	]

];
