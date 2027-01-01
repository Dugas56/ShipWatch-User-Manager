<?php
/**
 * @copyright (c) 2027 ShipWatch — Ship & Air Watch
 * @license GNU General Public License, version 2 (GPL-2.0-only)
 */

namespace shipwatch\usermanager\event;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
class listener implements EventSubscriberInterface
{
	private $auth;
	private $user;
	private $language;
	private $template;
	private $helper;
	public function __construct($auth, $user, $language, $template, $helper) {
		$this->auth = $auth;
		$this->user = $user;
		$this->language = $language;
		$this->template = $template;
		$this->helper = $helper;
	}
	public static function getSubscribedEvents() {
		return ['core.page_header' => 'add_link'];
	}
	public function add_link() {
		if ($this->auth->acl_get('a_user') && !empty($this->user->data['is_registered'])) {
			$this->language->add_lang('usermanager', 'shipwatch/usermanager');
			$this->template->assign_var('U_SW_USER_MANAGER', $this->helper->route('shipwatch_usermanager_list'));
		}
	}
}
