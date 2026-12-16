<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function is_mobile_view_agent()
{
    $CI =& get_instance();
    $user_agent = strtolower((string) $CI->agent->agent_string());
    $android_desktop_view = strpos($user_agent, 'android') !== false
        && strpos($user_agent, 'mobile') === false
        && strpos($user_agent, 'tablet') === false;

    return $CI->agent->is_mobile() && !$android_desktop_view;
}

function mobile_view_max_width()
{
    return is_mobile_view_agent() ? '1024px' : '767.98px';
}

function desktop_view_min_width($desktop_min_width = 768)
{
    return is_mobile_view_agent() ? '1025px' : $desktop_min_width . 'px';
}
