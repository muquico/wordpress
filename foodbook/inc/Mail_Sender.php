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

abstract class Mail_Sender {

	public $subject;
	public $receiverEmail;
	public $senderEmail;
	protected $order_id; 

	function __construct() {}

	/**
	 * [geReceiverEmail description]
	 * @return [type] [description]
	 */
	public function setReceiverEmail() {}
	/**
	 * [getSenderEmail description]
	 * @return [type] [description]
	 */
	public function setSenderEmail() {}
	/**
	 * [getSubject description]
	 * @return [type] [description]
	 */
	public function setSubject() {}
	/**
	 * [geReceiverEmail description]
	 * @return [type] [description]
	 */
	private function getReceiverEmail() {
		return $this->receiverEmail;
	}
	/**
	 * [getSenderEmail description]
	 * @return [type] [description]
	 */
	private function getSenderEmail() {
		return $this->senderEmail;
	}
	/**
	 * [getSubject description]
	 * @return [type] [description]
	 */
	private function getSubject() {
		return $this->subject;
	}
	
	/**
	 * [getMessage description]
	 * @return [type] [description]
	 */
    private function getMessage() {
        $message = $this->mailTemplate();
        
        // Añadir punto de venta si existe
        $branch_name = $this->getBranchInfo();
        if( !empty($branch_name) ) {
            $message .= '<p><strong>'.esc_html__('Punto de venta:', 'foodbook').'</strong> '.esc_html($branch_name).'</p>';
        }
        
        return $message;
    }
	/**
	 * [mailTemplate description]
	 * @return [type] [description]
	 */
	abstract protected function mailTemplate();
	/**
	 * [setHeader description]
	 */
	private function setHeader() {

		// Always set content-type when sending HTML email
		$headers  = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

		// More headers
		$headers .= 'From: <'.$this->senderEmail.'>' . "\r\n";
		return $headers;
	}
    /**
     * Obtiene el nombre del punto de venta
     */
    protected function getBranchInfo() {
        if( empty($this->order_id) ) return '';
        
        $branch_id = get_post_meta( $this->order_id, '_fb_pickup_branch', true );
        
        if( !empty($branch_id) ) {
            $branch = get_post( $branch_id );
            return $branch ? $branch->post_title : '';
        }
        
        return '';
    }
	/**
	 * [mailFunc description]
	 * @return [type] [description]
	 */
	public function mailFunc() {
		return $response = wp_mail( sanitize_email( $this->getReceiverEmail() ) , esc_html( $this->getSubject() ), $this->getMessage(), $this->setHeader() );
	}

}