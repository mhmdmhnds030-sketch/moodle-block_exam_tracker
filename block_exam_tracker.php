<?php
defined('MOODLE_INTERNAL') || die();

class block_exam_tracker extends block_base {

    public function init() {
        $this->title = get_string('pluginname', 'block_exam_tracker');
    }

    public function get_content() {
        global $DB, $USER, $OUTPUT;

        if ($this->content !== null) {
            return $this->content;
        }

        if (!isloggedin() || isguestuser()) {
            return null;
        }

        $this->content = new stdClass();

        // استعلام آمن 100% يجلب أحدث 5 اختبارات مع اسم المساق ورقم الوحدة (Course Module ID)
        $sql = "SELECT q.id, q.name, c.fullname AS coursename, cm.id AS cmid
                  FROM {quiz} q
                  JOIN {course} c ON c.id = q.course
                  JOIN {course_modules} cm ON cm.instance = q.id
                  JOIN {modules} m ON m.id = cm.module AND m.name = 'quiz'
                 WHERE cm.visible = 1
              ORDER BY q.timemodified DESC";

        $records = $DB->get_records_sql($sql, [], 0, 5);
        $quizcount = (int) $DB->count_records('quiz');

        $quizzes = [];
        foreach ($records as $record) {
            $url = new moodle_url('/mod/quiz/view.php', ['id' => $record->cmid]);
            $quizzes[] = [
                'name'       => format_string($record->name),
                'coursename' => format_string($record->coursename),
                'url'        => $url->out(false),
            ];
        }

        // تجهيز البيانات وإرسالها لقالب Mustache (الذي يحمي تلقائياً من XSS)
        $templatedata = [
            'username'    => fullname($USER),
            'welcomemsg'  => get_string('welcome_msg', 'block_exam_tracker'),
            'totallabel'  => get_string('total_quizzes', 'block_exam_tracker'),
            'latestlabel' => get_string('latest_quizzes', 'block_exam_tracker'),
            'startlabel'  => get_string('start_exam', 'block_exam_tracker'),
            'noquizzes'   => get_string('no_quizzes', 'block_exam_tracker'),
            'quizcount'   => $quizcount,
            'hasquizzes'  => !empty($quizzes),
            'quizzes'     => $quizzes,
        ];

        $this->content->text = $OUTPUT->render_from_template('block_exam_tracker/tracker_view', $templatedata);
        $this->content->footer = '';

        return $this->content;
    }
}
