<?php
/** 
 * @package     Pricelabs E4jConnect-VikBooking
 * @subpackage  core
 * @author      E4J s.r.l.
 * @copyright   Copyright (C) 2024 E4J s.r.l. All Rights Reserved.
 * @license     http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 * @link        https://vikwp.com | https://e4jconnect.com
 */

// No direct access
defined('ABSPATH') or die('No script kiddies please!');

// software version
define('PRICELABS_E4JCONNECT_VIKBOOKING_SOFTWARE_VERSION', '2.3.1');

// plugin base path
define('E4JCONNECT_PRICELABS_BASE', dirname(__FILE__));

// plugin resources URI
define('E4JCONNECT_PRICELABS_RESOURCES', plugin_dir_url(__FILE__) . 'resources/');

// VikBooking minimum software version
define('PRICELABS_VBO_MINIMUM_REQUIRED_VERSION', '1.6.7');

// VikChannelManager minimum software version
define('PRICELABS_VCM_MINIMUM_REQUIRED_VERSION', '1.8.24');
