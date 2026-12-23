<?php
/**
 * The only place where phone numbers, address and menu are written. The company is invented.
 * shortcut: a file, not a settings screen; move it to WordPress menus and a settings page on a real site.
 */
return [
	'name'    => 'Sample Fence Co.',
	'phones'  => [
		[ 'label' => 'Local', 'text' => '(555) 555-0142', 'tel' => '+15555550142' ],
		[ 'label' => 'Toll free', 'text' => '1-800-555-0199', 'tel' => '+18005550199' ],
	],
	'address' => '1 Sample Street, Sampletown',
	'types'   => [ 'Fence', 'Decking', 'Railing', 'Gates', 'Pergola', 'Other' ],
	// Section => address => [ label, request type chosen in the form ].
	'menu'    => [
		'Services'      => [
			'fencing'  => [ 'Fencing', 'Fence' ],
			'decking'  => [ 'Decking', 'Decking' ],
			'railing'  => [ 'Railing', 'Railing' ],
			'gates'    => [ 'Gates', 'Gates' ],
			'pergolas' => [ 'Pergolas', 'Pergola' ],
		],
		'Finished jobs' => [
			'pool-fence'    => [ 'Pool fence', 'Fence' ],
			'stepped-fence' => [ 'Stepped fence on a slope', 'Fence' ],
		],
		'Guides'        => [
			'frost-and-foundations' => [ 'Frost and foundations', 'Fence' ],
			'choosing-a-material'   => [ 'Choosing a material', 'Fence' ],
		],
		'About'         => [
			'about-us' => [ 'About us', 'Other' ],
			'contact'  => [ 'Contact', 'Other' ],
		],
	],
];
