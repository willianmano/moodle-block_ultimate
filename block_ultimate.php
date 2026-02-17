<?php
// This file is part of ultimate block for Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * ultimate block definition
 *
 * @package   block_ultimate
 * @copyright 2017 Willian Mano http://conecti.me
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * ultimate block definition class
 *
 * @copyright 2017 Willian Mano http://conecti.me
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_ultimate extends block_base {

    /**
     * Sets the block title
     *
     * @return void
     *
     * @throws coding_exception
     */
    public function init() {
        $this->title = get_string('ultimate', 'block_ultimate');
    }

    /**
     * Controls the block title based on instance configuration
     *
     * @return bool
     */
    public function specialization() {
        $title = isset($this->config->title) ? trim($this->config->title) : '';
        if (!empty($title)) {
            $this->title = format_string($this->config->title);
        }
    }

    /**
     * Defines where the block can be added
     *
     * @return array
     */
    public function applicable_formats() {
        return array(
            'course-view'    => true,
            'site'           => true,
            'mod'            => false,
            'my'             => true
        );
    }

    /**
     * Creates the blocks main content
     *
     * @return stdClass|stdObject
     *
     * @throws coding_exception
     * @throws dml_exception
     */
    public function get_content() {
        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = new stdClass;
        $this->content->footer = '';

        $renderer = $this->page->get_renderer('local_ultimate');

        $config = [
            'showavatar' => ($this->config->showavatar ?? true),
            'showcoins' => ($this->config->showcoins ?? true),
            'showbadges' => ($this->config->showbadges ?? true),
            'showleaderboard' => ($this->config->showleaderboard ?? true),
            'showmarket' => ($this->config->showmarket ?? true),
        ];

        $contentrenderable = new \local_ultimate\output\block($this->page->course, $this->page->context, $config);

        $this->content->text = $renderer->render($contentrenderable);

        $showmarket = $this->config->showmarket ?? true;
        $ismarketisntalled = class_exists('\local_ultimate_market\output\block');
        if ($showmarket && $ismarketisntalled) {
            $contentrenderable = new \local_ultimate_market\output\block($this->page->course, $this->page->context);

            $this->content->text .= $renderer->render($contentrenderable);
        }

        return $this->content;
    }

    /**
     * Allow block instance configuration
     *
     * @return bool
     */
    public function has_config() {
        return true;
    }

    public function hide_header() {
        return true;
    }
}
