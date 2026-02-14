<?php
// This file is part of Ranking block for Moodle - http://moodle.org/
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
 * Ranking block configuration form definition
 *
 * @package   block_ultimate
 * @copyright 2026 Willian Mano http://conecti.me
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once("$CFG->libdir/formslib.php");

/**
 * Ranking block configuration form definition class
 *
 * @copyright 2017 Willian Mano http://conecti.me
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_ultimate_edit_form extends block_edit_form {

    /**
     * Ranking form definition
     *
     * @param mixed $mform
     * @return void
     */
    public function specific_definition($mform) {
        $mform->addElement('header', 'displayinfo', get_string('configuration', 'block_ultimate'));

        $mform->addElement('text', 'title', get_string('blocktitle', 'block_ultimate'));
        $mform->setDefault('title', get_string('ultimate', 'block_ultimate'));
        $mform->addRule('title', null, 'required', null, 'client');

        $choices = array();
        $choices['0'] = get_string('no');
        $choices['1'] = get_string('yes');

        $mform->addElement('select', 'showavatar', get_string('showavatar', 'block_ultimate'), $choices);
        $mform->setDefault('showavatar', 1);
        $mform->addRule('showavatar', null, 'required', null, 'client');

        $mform->addElement('select', 'showbadges', get_string('showbadges', 'block_ultimate'), $choices);
        $mform->setDefault('showbadges', 1);
        $mform->addRule('showbadges', null, 'required', null, 'client');

        $mform->addElement('select', 'showranking', get_string('showranking', 'block_ultimate'), $choices);
        $mform->setDefault('showranking', 1);
        $mform->addRule('showranking', null, 'required', null, 'client');
    }
}