<?php

use hypeJunction\Inbox\Message;

$limit = get_input('limit', 20);
$offset = get_input('offset', 0);

elgg_call(ELGG_SHOW_DISABLED_ENTITIES, function () use (&$offset, $limit) {
$messages = array();
$batch = hypeInbox()->model->getUnhashedMessages(array(
	'limit' => $limit,
	'offset' => $offset,
		));

foreach ($batch as $message) {
	$messages[] = $message;
}

if (empty($messages)) {
	print json_encode(array('complete' => true));
	forward(REFERER);
}

$site = elgg_get_site_entity();

foreach ($messages as $msg) {

	if (!$msg instanceof Message) {
		continue;
	}
	
	$msg->msgHash = $msg->calcHash();

	$msg->msgType = Message::TYPE_PRIVATE;

	elgg_log("Updated message $msg->guid (hash : $msg->msgHash; type : $msg->msgType");

	if (!$msg->save()) {
		$offset++;
	}
}

print json_encode(array(
	'offset' => $offset
));

forward(REFERER);
});
