<?php 
require_once VENDOR; // change path as needed

$fb = new \Facebook\Facebook([
  'app_id' => FB_ID,
  'app_secret' => FB_SECRET,
  'default_graph_version' => FB_GRAPH_VERSION,
]);

$helper = $fb->getCanvasHelper();
//$helper = $fb->getPageTabHelper();
//$helper = $fb->getJavaScriptHelper();
 
// Grab the signed request entity
$sr = $helper->getSignedRequest();
 
// Get the user ID if signed request exists
$user = $sr ? $sr->getUserId() : null;
 
if ( $user ) {
  try {
 
    // Get the access token
    $accessToken = $helper->getAccessToken();
  } catch( Facebook\Exceptions\FacebookSDKException $e ) {
 
    // There was an error communicating with Graph
    echo $e->getMessage();
    exit;
  }
}
?>