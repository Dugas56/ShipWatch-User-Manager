<?php
/**
 * @copyright (c) 2027 ShipWatch — Ship & Air Watch
 * @license GNU General Public License, version 2 (GPL-2.0-only)
 */

if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

$lang = array_merge($lang, [
	'SWUM_TITLE' => 'ShipWatch User Manager',
	'SWUM_USERNAME' => 'Username',
	'SWUM_SEARCH_PLACEHOLDER' => 'Search username',
	'SWUM_STATUS' => 'Status',
	'SWUM_ALL' => 'All accounts',
	'SWUM_ACTIVE' => 'Active',
	'SWUM_INACTIVE' => 'Inactive',
	'SWUM_PENDING' => 'Pending registration',
	'SWUM_GROUP' => 'Group',
	'SWUM_ALL_GROUPS' => 'All groups',
	'SWUM_SORT' => 'Sort',
	'SWUM_NEWEST' => 'Newest first',
	'SWUM_NAME_SORT' => 'Username A–Z',
	'SWUM_LAST_VISIT' => 'Last visit',
	'SWUM_SEARCH' => 'Search',
	'SWUM_RESET' => 'Reset',
	'SWUM_MATCHING' => 'matching members',
	'SWUM_SHOWING' => 'Showing',
	'SWUM_SELECTED_ONLY' => 'Selected accounts only',
	'SWUM_SELECT' => 'Select',
	'SWUM_EMAIL' => 'Email',
	'SWUM_DEFAULT_GROUP' => 'Default group',
	'SWUM_REGISTERED' => 'Registered',
	'SWUM_POSTS' => 'Posts',
	'SWUM_ACCOUNT' => 'Account',
	'SWUM_MANAGE' => 'Manage',
	'SWUM_NO_MATCHES' => 'No matching members.',
	'SWUM_SHOW_SELECTED' => 'Show selected accounts',
	'SWUM_PREV' => 'Previous page',
	'SWUM_NEXT' => 'Next page',
	'SWUM_BULK_INACTIVE' => 'Bulk manage inactive accounts',
	'SWUM_HELP' => 'Manage opens the native phpBB administration screen. Bulk activation, reminders and deletion use phpBB’s existing permission and confirmation controls.',
	'SWUM_CREDIT' => 'Brought to you by ShipWatch — Ship & Air Watch',
	'SWUM_NAV' => 'Manage Users',
	'SWUM_NAV_TITLE' => 'Manage forum members',
	'SWUM_FOUNDER' => 'Founder',
	'SWUM_NEVER' => 'Never recorded',
]);
