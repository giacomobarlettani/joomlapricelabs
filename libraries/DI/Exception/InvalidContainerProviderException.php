<?php
/** 
 * @package     Pricelabs E4jConnect-VikBooking
 * @subpackage  DI
 * @author      E4J s.r.l.
 * @copyright   Copyright (C) 2024 E4J s.r.l. All Rights Reserved.
 * @license     http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 * @link        https://vikwp.com | https://e4jconnect.com
 */

namespace E4JConnect\Pricelabs\DI\Exception;

// No direct access
defined('ABSPATH') or die('No script kiddies please!');

use E4JConnect\Pricelabs\Psr\Container\ContainerExceptionInterface;

/**
 * The specified provider is not a valid instance.
 * 
 * @since 1.0
 */
class InvalidContainerProviderException extends \RuntimeException implements ContainerExceptionInterface
{

}
