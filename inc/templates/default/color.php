<?php
// Every palette gives each slot the same role, so that one stylesheet
// works with all of them:
//   color_50   page and cards           color_500  accent (links, buttons)
//   color_100  alternate surface        color_600  secondary text
//   color_200  lines, sunken surface    color_700  soft text
//   color_300  strong lines             color_800  strong text
//   color_400  muted text, hints        color_900  text
//   color_menu, color_menu_end          the side menu, top to bottom
//   color_scheme                        light or dark, for the browser's
//                                       own controls and scrollbars
//   color_shadow, color_highlight       the shadow under the header, and
//                                       the light line along its edge
$color_palette = array('light' => array('color_50'  => '#fff',
                                        'color_100' => '#f8f9fb',
                                        'color_200' => '#eceef2',
                                        'color_300' => '#d3d7de',
                                        'color_400' => '#ADADAD',
                                        'color_500' => '#2196f3',
                                        'color_600' => '#6A6E7D',
                                        'color_700' => '#5A5E6B',
                                        'color_800' => '#4D515C',
                                        'color_900' => '#1d2129',
                                        'color_menu'     => '#5A5E6B',
                                        'color_menu_end' => '#4D515C',
                                        'color_scheme'   => 'light',
                                        'color_shadow'    => 'rgba(16, 24, 40, 0.18)',
                                        'color_highlight' => 'rgba(255, 255, 255, 0.4)'),
                       'dark'  => array('color_50'  => '#14191f',
                                        'color_100' => '#1b2129',
                                        'color_200' => '#2a323d',
                                        'color_300' => '#3a4450',
                                        'color_400' => '#7b8593',
                                        'color_500' => '#4a9ff0',
                                        'color_600' => '#a4adb9',
                                        'color_700' => '#b9c1cb',
                                        'color_800' => '#d3d9e0',
                                        'color_900' => '#eef1f5',
                                        'color_menu'     => '#1c232c',
                                        'color_menu_end' => '#10151a',
                                        'color_scheme'   => 'dark',
                                        'color_shadow'    => 'rgba(0, 0, 0, 0.7)',
                                        'color_highlight' => 'rgba(0, 0, 0, 0.35)'));
?>
