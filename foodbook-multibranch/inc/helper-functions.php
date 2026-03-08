<?php 
/**
 *
 * @package     Foodbook
 * @author      ThemeLooks
 * @copyright   2020 ThemeLooks
 * @license     GPL-2.0-or-later
 *
 *
 */

/**
 *
 * Get branch users
 * 
 * 
 */

function foodbook_get_users_role_branch_manager() {


  $users = get_users( [ 'role__in' => [ 'branch_manager' ] ] );

  $getUser = [ '0' => 'Select Branch Manager' ];

  foreach( $users as $user ) {

    $getUser[$user->ID] = $user->display_name;

  }

  return $getUser;

}

/**
 *
 * Get kitchen users
 * 
 * 
 */


function foodbook_get_users_role_kitchen_manager() {

  $users = get_users( [ 'role__in' => [ 'kitchen_manager' ] ] );

  $getUser = [ '0' => 'Select Kitchen Manager' ];

  foreach( $users as $user ) {

    $getUser[$user->ID] = $user->display_name;

  }

  return $getUser;

}

/**
 * foodbook_multibranch_get_decimal_step_value get step value to be used with number field using
 * wc_get_price_decimals
 * @return string
 */
function foodbook_multibranch_get_decimal_step_value() {
  $decimal_places = wc_get_price_decimals(); 
  $step_value = '0.' . str_repeat('0', max(0, $decimal_places - 1)) . '1';    
  return $step_value;
}
