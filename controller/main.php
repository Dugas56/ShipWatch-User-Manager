<?php
/**
 * @copyright (c) 2027 ShipWatch — Ship & Air Watch
 * @license GNU General Public License, version 2 (GPL-2.0-only)
 */

namespace shipwatch\usermanager\controller;
use phpbb\exception\http_exception;
class main
{
	private $auth, $user, $language, $request, $db, $template, $helper, $root, $ext;
	public function __construct($auth, $user, $language, $request, $db, $template, $helper, $root, $ext) {
		$this->auth = $auth;
		$this->user = $user;
		$this->language = $language;
		$this->request = $request;
		$this->db = $db;
		$this->template = $template;
		$this->helper = $helper;
		$this->root = $root;
		$this->ext = $ext;
	}
	private function route($params = []) {
		return $this->helper->route('shipwatch_usermanager_list', $params);
	}
	private function acp($query) {
		return append_sid($this->root . 'adm/index.' . $this->ext, $query, true, $this->user->session_id);
	}
	public function display() {
		if (!$this->auth->acl_get('a_user') || empty($this->user->data['is_registered'])) {
			throw new http_exception(403, 'NOT_AUTHORISED');
		}
		$this->language->add_lang('usermanager', 'shipwatch/usermanager');
		$q = trim($this->request->variable('q', '', true));
		$status = $this->request->variable('status', 'all');
		if (!in_array($status, ['all','active','inactive','pending'], true)) { $status = 'all'; }
		$group = max(0, $this->request->variable('group', 0));
		$start = max(0, min(10000000, $this->request->variable('start', 0)));
		$sort = $this->request->variable('sort', 'new');
		$orders = ['new'=>'u.user_regdate DESC','name'=>'u.username_clean ASC','visit'=>'u.user_lastvisit DESC'];
		if (!isset($orders[$sort])) { $sort = 'new'; }
		$selected = array_values(array_unique(array_filter(array_map('intval', array_slice($this->request->variable('selected', [0]), 0, 50)), function($id) { return $id > 0; })));
		$where = ['u.user_id <> ' . (int) ANONYMOUS, 'u.user_type <> ' . (int) USER_IGNORE];
		if ($q !== '') { $where[] = 'u.username_clean ' . $this->db->sql_like_expression($this->db->get_any_char() . utf8_clean_string($q) . $this->db->get_any_char()); }
		if ($status === 'active') { $where[] = 'u.user_type IN (' . USER_NORMAL . ', ' . USER_FOUNDER . ')'; }
		if ($status === 'inactive' || $status === 'pending') { $where[] = 'u.user_type = ' . USER_INACTIVE; }
		if ($status === 'pending') { $where[] = 'u.user_inactive_reason = ' . INACTIVE_REGISTER; }
		if ($group) { $where[] = 'EXISTS (SELECT 1 FROM ' . USER_GROUP_TABLE . ' ug WHERE ug.user_id = u.user_id AND ug.group_id = ' . (int) $group . ' AND ug.user_pending = 0)'; }
		if ($selected) { $where[] = $this->db->sql_in_set('u.user_id', $selected); }
		$whereSql = implode(' AND ', $where);
		$res = $this->db->sql_query('SELECT COUNT(*) AS total FROM ' . USERS_TABLE . ' u WHERE ' . $whereSql);
		$total = (int) $this->db->sql_fetchfield('total', false, $res);
		$this->db->sql_freeresult($res);
		if ($start >= $total) { $start = 0; }
		$per = 50;
		$sql = 'SELECT u.user_id,u.username,u.user_type,u.user_email,u.user_regdate,u.user_lastvisit,u.user_inactive_reason,u.user_posts,g.group_name,g.group_type FROM ' . USERS_TABLE . ' u LEFT JOIN ' . GROUPS_TABLE . ' g ON g.group_id = u.group_id WHERE ' . $whereSql . ' ORDER BY ' . $orders[$sort] . ', u.user_id DESC';
		$res = $this->db->sql_query_limit($sql, $per, $start);
		while ($row = $this->db->sql_fetchrow($res)) {
			$inactive = (int)$row['user_type'] === USER_INACTIVE;
			$founder = (int)$row['user_type'] === USER_FOUNDER;
			$pending = $inactive && (int)$row['user_inactive_reason'] === INACTIVE_REGISTER;
			$name = $row['group_name'] ?: '';
			if ($name && (int)$row['group_type'] === GROUP_SPECIAL) { $name = $this->language->lang('G_' . $name); }
			$this->template->assign_block_vars('member', [
				'ID'=>(int)$row['user_id'],
				'NAME'=>htmlspecialchars_decode($row['username'], ENT_QUOTES),
				'EMAIL'=>htmlspecialchars_decode($row['user_email'], ENT_QUOTES),
				'GROUP'=>htmlspecialchars_decode($name, ENT_QUOTES),
				'STATUS'=>$this->language->lang($founder ? 'SWUM_FOUNDER' : ($pending ? 'SWUM_PENDING' : ($inactive ? 'SWUM_INACTIVE' : 'SWUM_ACTIVE'))),
				'IS_INACTIVE'=>$inactive,
				'JOINED'=>$this->user->format_date((int)$row['user_regdate']),
				'LAST_VISIT'=>$row['user_lastvisit'] ? $this->user->format_date((int)$row['user_lastvisit']) : $this->language->lang('SWUM_NEVER'),
				'POSTS'=>(int)$row['user_posts'],
				'U_MANAGE'=>$this->acp('i=users&amp;mode=overview&amp;u='.(int)$row['user_id']),
			]);
		}
		$this->db->sql_freeresult($res);
		$res = $this->db->sql_query('SELECT group_id,group_name,group_type FROM ' . GROUPS_TABLE . ' ORDER BY group_name');
		while ($row = $this->db->sql_fetchrow($res)) {
			$name = (int)$row['group_type'] === GROUP_SPECIAL ? $this->language->lang('G_' . $row['group_name']) : $row['group_name'];
			$this->template->assign_block_vars('group_option', ['ID'=>(int)$row['group_id'],'NAME'=>htmlspecialchars_decode($name, ENT_QUOTES),'SELECTED'=>(int)$row['group_id']===$group]);
		}
		$this->db->sql_freeresult($res);
		$params = ['q'=>$q,'status'=>$status,'group'=>$group,'sort'=>$sort];
		if ($selected) { $params['selected'] = $selected; }
		$this->template->assign_vars([
			'U_LIST'=>$this->route(), 'U_INACTIVE'=>$this->acp('i=inactive&amp;mode=list'),
			'U_PREV'=>$start>0?$this->route(array_merge($params,['start'=>max(0,$start-$per)])):'',
			'U_NEXT'=>$start+$per<$total?$this->route(array_merge($params,['start'=>$start+$per])):'',
			'SEARCH'=>htmlspecialchars_decode($q,ENT_QUOTES), 'STATUS_FILTER'=>$status,'SORT_FILTER'=>$sort, 'GROUP_FILTER'=>$group,
			'TOTAL'=>$total,'FIRST'=>$total?$start+1:0,'LAST'=>min($start+$per,$total),'IS_SELECTED'=>!empty($selected),
		]);
		$response = $this->helper->render('@shipwatch_usermanager/users.html', $this->language->lang('SWUM_TITLE'));
		$response->headers->set('Cache-Control', 'private, no-store, max-age=0');
		$response->headers->set('X-Robots-Tag','noindex, nofollow');
		$response->headers->set('Referrer-Policy','no-referrer');
		return $response;
	}
}
