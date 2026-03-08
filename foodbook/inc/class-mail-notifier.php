<?php 
namespace FoodBook\Inc;
/**
 *
 * @package     Foodbook
 * @author      ThemeLooks
 * @copyright   2020 ThemeLooks
 * @license     GPL-2.0-or-later
 *
 *
 */

class Mail_Notifier {

	public static $subject;
	public static $receiverEmail;
	public static $senderEmail;
	public static $options;
	public static $getStatus;
	public static $orderData;

	function __construct() {

		self::$options = get_option('foodbook_options');
		self::setSenderEmail();
		self::setSubject();
	}

	/**
	 * [setOrderData description]
	 * @param [type] $order [description]
	 */
	public function setOrderData( $order ) {
				
		self::$orderData = $order;
		return $this;
	}

	/**
	 * [geReceiverEmail description]
	 * @return [type] [description]
	 */
	public function setReceiverEmail() {
				
		self::$receiverEmail = self::$orderData->get_billing_email();
		return $this;  
	}
	/**
	 * [getSenderEmail description]
	 * @return [type] [description]
	 */
	private static function setSenderEmail() {
		self::$senderEmail = get_option('woocommerce_email_from_address');
	}
	/**
	 * [getSubject description]
	 * @return [type] [description]
	 */
	public function setSubject() {
		$options = self::$options;
		self::$subject = !empty( $options['subject-text'] ) ? esc_html( $options['subject-text'] ) : sprintf( esc_html__(' %s Order Status', 'foodbook' ), get_bloginfo('name') );
	}
	/**
	 * [geReceiverEmail description]
	 * @return [type] [description]
	 */
	private static function getReceiverEmail() {
		return self::$receiverEmail;
	}
	/**
	 * [getSenderEmail description]
	 * @return [type] [description]
	 */
	private static function getSenderEmail() {
		return self::$senderEmail;
	}
	/**
	 * [getSubject description]
	 * @return [type] [description]
	 */
	private static function getSubject() {
		return self::$subject;
	}
	/**
	 * [getMessage description]
	 * @return [type] [description]
	 */
	private static function getMessage() {
		return self::mailTemplate();
	}

	/**
	 * [setHeader description]
	 */
	private static function setHeader() {

		// Always set content-type when sending HTML email
		$headers  = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

		// More headers
		$headers .= 'From: <'.self::$senderEmail.'>' . "\r\n";
		return $headers;
	}
	/**
	 * [mailFunc description]
	 * @return [type] [description]
	 */
	public static function mailFunc() {
		$response = wp_mail( sanitize_email( self::getReceiverEmail() ) , esc_html( self::getSubject() ), self::getMessage(), self::setHeader() );
	}
	/**
	 * [mailTemplate description]
	 * @return [type] [description]
	 */
	public static function mailTemplate() {

		$dateTimeMap = \FoodBook\Date_Time_Map::getDateTime();
  		
		$options 	  = self::$options;
		$order 	 	  =  self::$orderData;
		$orderId 	  =  $order->get_id();
		$customerName =  $order->get_billing_first_name();
		$getStatus 	  = self::$getStatus;
		$dateTime 	  =  $dateTimeMap->format('d-M-Y h:i:sa');

		$headerText = !empty( $options['et-header-text'] ) ? $options['et-header-text'] : esc_html__( 'Thanks for shopping with us', 'foodbook' );
		$footerText = !empty( $options['et-footer-text'] ) ? $options['et-footer-text'] : esc_html__( 'Thanks for shopping with us.', 'foodbook' );
		$bgColor = !empty( $options['et-bg-color'] ) ? $options['et-bg-color'] : '#96588a';


		$template = "
				<html>
				<body>
				<div style='border:1px solid #eee;background-color:#fff;width:600px;margin:0 auto;'>
				<h2 style='background-color:$bgColor;color:#fff;padding:30px 0px;padding-left:25px;margin-bottom: 30px;margin-top: 0px;'>$headerText</h2>
				<div style='padding-left:25px;'>
				<p>Hi $customerName,</p>
				<p>$getStatus</p>
				<p>[Order #$orderId] ($dateTime)</p>
				<p>$footerText</p>
				</div>
				</div>
				</body>
				</html>
				";
		return $template;

	}
	/**
	 * [setStatus description]
	 * @param [type] $status [description]
	 */
	public function setStatus( $status ) {

		$options = self::$options;

		$getStatus = '';

		switch( $status ) {		

			case 'OC':
				$getStatus 	= !empty( $options['on-cancel-text'] ) ? $options['on-cancel-text'] : esc_html__( 'Order Cancelled', 'foodbook' );
			break;
			case 'STC':
				$getStatus  = !empty( $options['on-stc-text'] ) ? $options['on-stc-text'] : esc_html__( 'Send to Cooking', 'foodbook' );
			break;
			case 'AC':
				$getStatus 	= !empty( $options['on-ac-text'] ) ? $options['on-ac-text'] : esc_html__( 'Accepted cooking', 'foodbook' );
			break;
			case 'CC':
				$getStatus 	= !empty( $options['on-cc-text'] ) ? $options['on-cc-text'] : esc_html__( 'Coooking completed', 'foodbook' );
			break;
			case 'OWD':
				$getStatus 	= !empty( $options['on-owd-text'] ) ? $options['on-owd-text'] : esc_html__( 'On the way to delivery', 'foodbook' );
			break;
			case 'DC':
				$getStatus 	= !empty( $options['on-dc-text'] ) ? $options['on-dc-text'] : esc_html__( 'Delivery Completed', 'foodbook' );
			break;

			case 'AO':
				$getStatus 	= !empty( $options['on-ao-text'] ) ? $options['on-ao-text'] : esc_html__( 'Accept Order', 'foodbook' );
			break;
			case 'OF':
				$getStatus  = !empty( $options['on-of-text'] ) ? $options['on-of-text'] : esc_html__( 'Order Failed', 'foodbook' );
			break;
			case 'PO':
				$getStatus 	= !empty( $options['on-po-text'] ) ? $options['on-po-text'] : esc_html__( 'Pre Order', 'foodbook' );
			break;
			case 'PROC':
				$getStatus 	= !empty( $options['on-p-text'] ) ? $options['on-p-text'] : esc_html__( 'Processing', 'foodbook' );
			break;
			case 'RD':
				$getStatus 	= !empty( $options['on-rtd-text'] ) ? $options['on-rtd-text'] : esc_html__( 'Ready to Delivery', 'foodbook' );
			break;
			case 'RP':
				$getStatus 	= !empty( $options['on-rtp-text'] ) ? $options['on-rtp-text'] : esc_html__( 'Ready to Pickup', 'foodbook' );
			break;			
			case 'OP':
				$getStatus 	= !empty( $options['on-op-text'] ) ? $options['on-op-text'] : esc_html__( 'Order Placed', 'foodbook' );
			break;

		}

		self::$getStatus = $getStatus;
		return $this;
	}

}