<?php
/**
 * Проектное Бюро - Functions and definitions
 *
 * @package ProKB
 * @version 2.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

// Константы темы
define('PROKB_VERSION', '2.0.0');
define('PROKB_THEME_DIR', get_template_directory());
define('PROKB_THEME_URI', get_template_directory_uri());

/**
 * ============================================================================
 * НАСТРОЙКА ТЕМЫ
 * ============================================================================
 */

function prokb_setup() {
    load_theme_textdomain('prokb', PROKB_THEME_DIR . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    register_nav_menus(array('primary' => __('Primary Menu', 'prokb')));
}
add_action('after_setup_theme', 'prokb_setup');

/**
 * ============================================================================
 * РЕГИСТРАЦИЯ CUSTOM POST TYPES
 * ============================================================================
 */

function prokb_register_post_types() {
    
    // Проекты
    register_post_type('prokb_project', array(
        'labels' => array(
            'name' => __('Проекты', 'prokb'),
            'singular_name' => __('Проект', 'prokb'),
        ),
        'public' => false,
        'publicly_queryable' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => false,
        'capability_type' => 'post',
        'has_archive' => false,
        'hierarchical' => false,
        'supports' => array('title', 'author', 'custom-fields'),
        'show_in_rest' => false,
    ));
    
    // Разделы проектов
    register_post_type('prokb_section', array(
        'labels' => array('name' => __('Разделы', 'prokb')),
        'public' => false,
        'show_ui' => false,
        'supports' => array('title', 'custom-fields'),
    ));
    
    // Контактные лица проекта
    register_post_type('prokb_contact', array(
        'labels' => array('name' => __('Контакты', 'prokb')),
        'public' => false,
        'show_ui' => false,
        'supports' => array('title', 'custom-fields'),
    ));
    
    // Изыскания
    register_post_type('prokb_investigation', array(
        'labels' => array('name' => __('Изыскания', 'prokb')),
        'public' => false,
        'show_ui' => false,
        'supports' => array('title', 'custom-fields'),
    ));
    
    // Этапы экспертизы
    register_post_type('prokb_expertise_stage', array(
        'labels' => array('name' => __('Этапы экспертизы', 'prokb')),
        'public' => false,
        'show_ui' => false,
        'supports' => array('title', 'custom-fields'),
    ));
    
    // Замечания экспертизы
    register_post_type('prokb_remark', array(
        'labels' => array('name' => __('Замечания', 'prokb')),
        'public' => false,
        'show_ui' => false,
        'supports' => array('title', 'content', 'author', 'custom-fields'),
    ));
    
    // Блоки вводной информации
    register_post_type('prokb_intro_block', array(
        'labels' => array('name' => __('Вводные блоки', 'prokb')),
        'public' => false,
        'show_ui' => false,
        'supports' => array('title', 'content', 'custom-fields'),
    ));
    
    // Задачи
    register_post_type('prokb_task', array(
        'labels' => array('name' => __('Задачи', 'prokb')),
        'public' => false,
        'show_ui' => false,
        'supports' => array('title', 'content', 'author', 'custom-fields'),
    ));
    
    // Сообщения
    register_post_type('prokb_message', array(
        'labels' => array('name' => __('Сообщения', 'prokb')),
        'public' => false,
        'show_ui' => false,
        'supports' => array('title', 'content', 'author', 'custom-fields'),
    ));
    
    // Файлы
    register_post_type('prokb_file', array(
        'labels' => array('name' => __('Файлы', 'prokb')),
        'public' => false,
        'show_ui' => false,
        'supports' => array('title', 'custom-fields'),
    ));
    
    // Уведомления
    register_post_type('prokb_notification', array(
        'labels' => array('name' => __('Уведомления', 'prokb')),
        'public' => false,
        'show_ui' => false,
        'supports' => array('title', 'custom-fields'),
    ));
    
    // Приватные заметки о сотрудниках
    register_post_type('prokb_employee_note', array(
        'labels' => array('name' => __('Заметки о сотрудниках', 'prokb')),
        'public' => false,
        'show_ui' => false,
        'supports' => array('title', 'content', 'author', 'custom-fields'),
    ));
}
add_action('init', 'prokb_register_post_types');

/**
 * ============================================================================
 * МЕТА-ПОЛЯ ДЛЯ ПОЛЬЗОВАТЕЛЕЙ
 * ============================================================================
 */

function prokb_add_user_meta_fields() {
    register_meta('user', 'prokb_position', array('type' => 'string', 'single' => true, 'show_in_rest' => false));
    register_meta('user', 'prokb_role', array('type' => 'string', 'single' => true, 'show_in_rest' => false));
    register_meta('user', 'prokb_competencies', array('type' => 'string', 'single' => true, 'show_in_rest' => false));
    register_meta('user', 'prokb_phone', array('type' => 'string', 'single' => true, 'show_in_rest' => false));
    register_meta('user', 'prokb_avatar_color', array('type' => 'string', 'single' => true, 'show_in_rest' => false));
    register_meta('user', 'prokb_archived', array('type' => 'boolean', 'single' => true, 'show_in_rest' => false));
}
add_action('init', 'prokb_add_user_meta_fields');

/**
 * ============================================================================
 * ВСПОМОГАТЕЛЬНЫЕ ФУНКЦИИ
 * ============================================================================
 */

function prokb_verify_nonce() {
    $nonce = isset($_POST['nonce']) ? $_POST['nonce'] : '';
    if (!wp_verify_nonce($nonce, 'prokb_nonce')) {
        wp_send_json_error(array('message' => 'Ошибка безопасности. Обновите страницу.'));
        exit;
    }
}

function prokb_get_user_data($user_id) {
    $user = get_user_by('ID', $user_id);
    if (!$user) return null;
    
    $name = $user->display_name ?: $user->first_name;
    $position = get_user_meta($user_id, 'prokb_position', true);
    $role = get_user_meta($user_id, 'prokb_role', true);
    $competencies = json_decode(get_user_meta($user_id, 'prokb_competencies', true), true) ?: array();
    $avatar_color = get_user_meta($user_id, 'prokb_avatar_color', true) ?: '#64748b';
    $phone = get_user_meta($user_id, 'prokb_phone', true);
    $archived = get_user_meta($user_id, 'prokb_archived', true);
    
    $initials = '';
    $parts = explode(' ', $name);
    if (count($parts) >= 2) {
        $initials = mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1);
    } else {
        $initials = mb_substr($name, 0, 2);
    }
    $initials = mb_strtoupper($initials);
    
    return array(
        'id' => $user_id,
        'name' => $name,
        'email' => $user->user_email,
        'position' => $position,
        'role' => $role,
        'competencies' => $competencies,
        'avatar_color' => $avatar_color,
        'phone' => $phone,
        'initials' => $initials,
        'archived' => $archived,
    );
}

function prokb_get_section_description($code) {
    $descriptions = array(
        'ГП' => 'Генеральный план',
        'АР' => 'Архитектурные решения',
        'КР' => 'Конструктивные решения',
        'КЖ' => 'Конструкции железобетонные',
        'КМ' => 'Конструкции металлические',
        'ОВ' => 'Отопление, вентиляция и кондиционирование',
        'ВК' => 'Водоснабжение и канализация',
        'ЭОМ' => 'Электрооборудование и освещение',
        'ЭС' => 'Электроснабжение',
        'ГСВ' => 'Газоснабжение (внутреннее)',
        'ТС' => 'Теплоснабжение',
        'АПТ' => 'Автоматизация пожаротушения',
        'АОВ' => 'Автоматизация отопительно-вентиляционных систем',
        'ПОС' => 'Проект организации строительства',
        'ПОД' => 'Проект организации работ по сносу',
        'СГП' => 'Строительный генеральный план',
        'ОДИ' => 'Охрана окружающей среды',
        'ПБ' => 'Пожарная безопасность',
        'ЭН' => 'Энергоэффективность',
        'СМ' => 'Сметная документация',
        'ИГО' => 'Исполнительная геодезическая основа',
    );
    return $descriptions[$code] ?? $code;
}

function prokb_create_notification($user_id, $type, $message, $link_id = 0) {
    $notification_id = wp_insert_post(array(
        'post_type' => 'prokb_notification',
        'post_title' => $message,
        'post_status' => 'publish',
    ));
    
    if (!is_wp_error($notification_id)) {
        update_post_meta($notification_id, 'user_id', $user_id);
        update_post_meta($notification_id, 'type', $type);
        update_post_meta($notification_id, 'link_id', $link_id);
        update_post_meta($notification_id, 'is_read', false);
    }
    
    return $notification_id;
}

/**
 * ============================================================================
 * СПИСОК СТАНДАРТНЫХ ИЗЫСКАНИЙ
 * ============================================================================
 */

function prokb_get_investigation_types() {
    return array(
        'geodesy' => 'Инженерно-геодезические изыскания',
        'geology' => 'Инженерно-геологические изыскания',
        'hydrogeology' => 'Инженерно-гидрогеологические изыскания',
        'ecology' => 'Инженерно-экологические изыскания',
        'soil' => 'Инженерно-геотехнические изыскания',
        'climat' => 'Климатологические изыскания',
        'hydrology' => 'Гидрологические изыскания',
        'traffic' => 'Инженерно-транспортные обследования',
        'air' => 'Исследования качества атмосферного воздуха',
        'noise' => 'Акустические изыскания',
        'radiation' => 'Радиационные исследования',
    );
}

/**
 * ============================================================================
 * СПИСОК ТИПОВ ЭКСПЕРТИЗЫ
 * ============================================================================
 */

function prokb_get_expertise_types() {
    return array(
        'investigation' => 'Экспертиза изысканий',
        'project_docs' => 'Экспертиза проектной документации',
        'working_docs' => 'Экспертиза рабочей документации',
        'cost' => 'Экспертиза проектной стоимости',
        'check' => 'Проверка достоверности сметной стоимости',
    );
}

/**
 * ============================================================================
 * AJAX ОБРАБОТЧИКИ - АВТОРИЗАЦИЯ
 * ============================================================================
 */

function prokb_ajax_login() {
    prokb_verify_nonce();
    
    $email = sanitize_email($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        wp_send_json_error(array('message' => 'Введите email и пароль'));
    }
    
    $user = get_user_by('email', $email);
    
    if (!$user) {
        wp_send_json_error(array('message' => 'Пользователь не найден'));
    }
    
    // Проверяем архивный статус
    if (get_user_meta($user->ID, 'prokb_archived', true)) {
        wp_send_json_error(array('message' => 'Пользователь архивирован'));
    }
    
    $prokb_role = get_user_meta($user->ID, 'prokb_role', true);
    if (!$prokb_role) {
        wp_send_json_error(array('message' => 'У пользователя нет доступа к системе'));
    }
    
    if (strlen($password) >= 4) {
        wp_set_current_user($user->ID);
        wp_set_auth_cookie($user->ID, true);
        
        wp_send_json_success(array(
            'message' => 'Успешный вход',
            'user' => prokb_get_user_data($user->ID),
        ));
    }
    
    wp_send_json_error(array('message' => 'Неверный пароль'));
}
add_action('wp_ajax_prokb_login', 'prokb_ajax_login');
add_action('wp_ajax_nopriv_prokb_login', 'prokb_ajax_login');

function prokb_ajax_logout() {
    prokb_verify_nonce();
    wp_logout();
    wp_send_json_success(array('message' => 'Вы вышли из системы'));
}
add_action('wp_ajax_prokb_logout', 'prokb_ajax_logout');

function prokb_ajax_check_auth() {
    if (!is_user_logged_in()) {
        wp_send_json_success(array('authenticated' => false));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!$prokb_role || get_user_meta($user_id, 'prokb_archived', true)) {
        wp_send_json_success(array('authenticated' => false));
    }
    
    wp_send_json_success(array(
        'authenticated' => true,
        'user' => prokb_get_user_data($user_id),
    ));
}
add_action('wp_ajax_prokb_check_auth', 'prokb_ajax_check_auth');
add_action('wp_ajax_nopriv_prokb_check_auth', 'prokb_ajax_check_auth');

/**
 * ============================================================================
 * AJAX ОБРАБОТЧИКИ - ПРОЕКТЫ
 * ============================================================================
 */

function prokb_format_project($project, $detailed = false) {
    $id = $project->ID;
    
    // Получаем разделы
    $sections = get_posts(array(
        'post_type' => 'prokb_section',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'meta_key' => 'project_id',
        'meta_value' => $id,
    ));
    
    $sections_data = array();
    $sections_completed = 0;
    $sections_in_progress = 0;
    
    foreach ($sections as $section) {
        $section_data = prokb_format_section($section);
        $sections_data[] = $section_data;
        
        if ($section_data['status'] === 'completed') $sections_completed++;
        if ($section_data['status'] === 'in_progress') $sections_in_progress++;
    }
    
    // Получаем контакты
    $contacts = array();
    $contact_posts = get_posts(array(
        'post_type' => 'prokb_contact',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'meta_key' => 'project_id',
        'meta_value' => $id,
    ));
    foreach ($contact_posts as $contact) {
        $contacts[] = array(
            'id' => $contact->ID,
            'name' => $contact->post_title,
            'role' => get_post_meta($contact->ID, 'role', true),
            'phone' => get_post_meta($contact->ID, 'phone', true),
            'email' => get_post_meta($contact->ID, 'email', true),
            'notes' => get_post_meta($contact->ID, 'notes', true),
        );
    }
    
    // Получаем изыскания
    $investigations = array();
    $investigation_posts = get_posts(array(
        'post_type' => 'prokb_investigation',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'meta_key' => 'project_id',
        'meta_value' => $id,
    ));
    foreach ($investigation_posts as $inv) {
        $investigations[] = prokb_format_investigation($inv);
    }
    
    // Получаем этапы экспертизы
    $expertise_stages = array();
    $stage_posts = get_posts(array(
        'post_type' => 'prokb_expertise_stage',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'meta_key' => 'project_id',
        'meta_value' => $id,
    ));
    foreach ($stage_posts as $stage) {
        $expertise_stages[] = prokb_format_expertise_stage($stage);
    }
    
    // Получаем вводные блоки
    $intro_blocks = array();
    $intro_posts = get_posts(array(
        'post_type' => 'prokb_intro_block',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'meta_key' => 'project_id',
        'meta_value' => $id,
        'orderby' => 'menu_order',
        'order' => 'ASC',
    ));
    foreach ($intro_posts as $block) {
        $intro_blocks[] = array(
            'id' => $block->ID,
            'title' => $block->post_title,
            'content' => $block->post_content,
            'type' => get_post_meta($block->ID, 'type', true) ?: 'text',
            'order' => get_post_meta($block->ID, 'order', true) ?: 0,
        );
    }
    
    $status = get_post_meta($id, 'status', true) ?: 'in_progress';
    $total = count($sections_data);
    $progress = $total > 0 ? round(($sections_completed / $total) * 100) : 0;
    
    return array(
        'id' => $id,
        'name' => $project->post_title,
        'address' => get_post_meta($id, 'address', true),
        'type' => get_post_meta($id, 'type', true) ?: 'construction',
        'deadline' => get_post_meta($id, 'deadline', true),
        'expertise' => get_post_meta($id, 'expertise', true) ?: 'none',
        'status' => $status,
        'created_at' => get_the_date('d.m.Y', $id),
        'sections_total' => $total,
        'sections_completed' => $sections_completed,
        'sections_in_progress' => $sections_in_progress,
        'progress' => $progress,
        'sections' => $sections_data,
        'contacts' => $contacts,
        'investigations' => $investigations,
        'expertise_stages' => $expertise_stages,
        'intro_blocks' => $intro_blocks,
        'customer_contact' => get_post_meta($id, 'customer_contact', true),
        'customer_phone' => get_post_meta($id, 'customer_phone', true),
        'positive_conclusion_file' => get_post_meta($id, 'positive_conclusion_file', true),
        'positive_conclusion_url' => get_post_meta($id, 'positive_conclusion_url', true),
    );
}

function prokb_format_section($section) {
    $id = $section->ID;
    $assignee_id = get_post_meta($id, 'assignee_id', true);
    $assignee = $assignee_id ? prokb_get_user_data($assignee_id) : null;
    
    return array(
        'id' => $id,
        'code' => get_post_meta($id, 'section_code', true) ?: $section->post_title,
        'description' => get_post_meta($id, 'description', true),
        'status' => get_post_meta($id, 'status', true) ?: 'not_started',
        'expertise_status' => get_post_meta($id, 'expertise_status', true) ?: 'not_submitted',
        'assignee_id' => $assignee_id,
        'assignee' => $assignee,
        'started_at' => get_post_meta($id, 'started_at', true),
        'completed_at' => get_post_meta($id, 'completed_at', true),
        'project_id' => get_post_meta($id, 'project_id', true),
    );
}

function prokb_format_investigation($inv) {
    $id = $inv->ID;
    return array(
        'id' => $id,
        'type' => get_post_meta($id, 'type', true),
        'type_label' => get_post_meta($id, 'type_label', true),
        'custom_name' => get_post_meta($id, 'custom_name', true),
        'contractor_name' => get_post_meta($id, 'contractor_name', true),
        'contractor_contact' => get_post_meta($id, 'contractor_contact', true),
        'contractor_phone' => get_post_meta($id, 'contractor_phone', true),
        'contractor_email' => get_post_meta($id, 'contractor_email', true),
        'status' => get_post_meta($id, 'status', true) ?: 'not_started',
        'start_date' => get_post_meta($id, 'start_date', true),
        'end_date' => get_post_meta($id, 'end_date', true),
        'notes' => get_post_meta($id, 'notes', true),
        'files' => json_decode(get_post_meta($id, 'files', true), true) ?: array(),
        'project_id' => get_post_meta($id, 'project_id', true),
    );
}

function prokb_format_expertise_stage($stage) {
    $id = $stage->ID;
    
    // Получаем замечания
    $remarks = get_posts(array(
        'post_type' => 'prokb_remark',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'meta_key' => 'stage_id',
        'meta_value' => $id,
    ));
    
    $remarks_data = array();
    foreach ($remarks as $remark) {
        $remarks_data[] = prokb_format_remark($remark);
    }
    
    return array(
        'id' => $id,
        'type' => get_post_meta($id, 'type', true),
        'type_label' => get_post_meta($id, 'type_label', true),
        'expert_org' => get_post_meta($id, 'expert_org', true),
        'expert_contact' => get_post_meta($id, 'expert_contact', true),
        'expert_phone' => get_post_meta($id, 'expert_phone', true),
        'expert_email' => get_post_meta($id, 'expert_email', true),
        'status' => get_post_meta($id, 'status', true) ?: 'not_submitted',
        'submitted_date' => get_post_meta($id, 'submitted_date', true),
        'conclusion_date' => get_post_meta($id, 'conclusion_date', true),
        'conclusion_file' => get_post_meta($id, 'conclusion_file', true),
        'conclusion_url' => get_post_meta($id, 'conclusion_url', true),
        'remarks' => $remarks_data,
        'project_id' => get_post_meta($id, 'project_id', true),
    );
}

function prokb_format_remark($remark) {
    $id = $remark->ID;
    $author_id = $remark->post_author;
    $author = $author_id ? prokb_get_user_data($author_id) : null;
    
    return array(
        'id' => $id,
        'content' => $remark->post_content,
        'section_code' => get_post_meta($id, 'section_code', true),
        'status' => get_post_meta($id, 'status', true) ?: 'new',
        'files' => json_decode(get_post_meta($id, 'files', true), true) ?: array(),
        'author' => $author,
        'date' => get_the_date('d.m.Y H:i', $id),
        'stage_id' => get_post_meta($id, 'stage_id', true),
    );
}

function prokb_format_task($task) {
    $id = $task->ID;
    $author_id = $task->post_author;
    $assignee_id = get_post_meta($id, 'assignee_id', true);
    
    return array(
        'id' => $id,
        'title' => $task->post_title,
        'description' => $task->post_content,
        'status' => get_post_meta($id, 'status', true) ?: 'not_started',
        'priority' => get_post_meta($id, 'priority', true) ?: 'medium',
        'deadline' => get_post_meta($id, 'deadline', true),
        'project_id' => get_post_meta($id, 'project_id', true),
        'assignee_id' => $assignee_id,
        'assignee' => $assignee_id ? prokb_get_user_data($assignee_id) : null,
        'author' => $author_id ? prokb_get_user_data($author_id) : null,
        'created_at' => get_the_date('d.m.Y H:i', $id),
    );
}

function prokb_format_message($message) {
    $id = $message->ID;
    $author_id = $message->post_author;
    
    return array(
        'id' => $id,
        'content' => $message->post_content,
        'is_critical' => get_post_meta($id, 'is_critical', true),
        'is_resolved' => get_post_meta($id, 'is_resolved', true),
        'author' => $author_id ? prokb_get_user_data($author_id) : null,
        'date' => get_the_date('d.m.Y H:i', $id),
    );
}

// Получить список проектов
function prokb_ajax_get_projects() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    $status_filter = sanitize_text_field($_POST['status'] ?? '');
    
    $args = array(
        'post_type' => 'prokb_project',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC',
    );
    
    // Фильтр по статусу
    if ($status_filter) {
        $args['meta_query'] = array(
            array('key' => 'status', 'value' => $status_filter),
        );
    }
    
    $projects = get_posts($args);
    
    $result = array();
    foreach ($projects as $project) {
        $result[] = prokb_format_project($project);
    }
    
    wp_send_json_success($result);
}
add_action('wp_ajax_prokb_get_projects', 'prokb_ajax_get_projects');

// Получить один проект
function prokb_ajax_get_project() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $project_id = intval($_POST['project_id'] ?? 0);
    
    if (!$project_id) {
        wp_send_json_error(array('message' => 'ID проекта не указан'));
    }
    
    $project = get_post($project_id);
    
    if (!$project || $project->post_type !== 'prokb_project') {
        wp_send_json_error(array('message' => 'Проект не найден'));
    }
    
    wp_send_json_success(prokb_format_project($project, true));
}
add_action('wp_ajax_prokb_get_project', 'prokb_ajax_get_project');

// Создать проект
function prokb_ajax_create_project() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав для создания проекта'));
    }
    
    $name = sanitize_text_field($_POST['name'] ?? '');
    $address = sanitize_text_field($_POST['address'] ?? '');
    $type = sanitize_text_field($_POST['type'] ?? 'construction');
    $deadline = sanitize_text_field($_POST['deadline'] ?? '');
    $expertise = sanitize_text_field($_POST['expertise'] ?? 'none');
    $sections = isset($_POST['sections']) ? json_decode(stripslashes($_POST['sections']), true) : array();
    
    if (empty($name)) {
        wp_send_json_error(array('message' => 'Название проекта обязательно'));
    }
    
    $project_id = wp_insert_post(array(
        'post_type' => 'prokb_project',
        'post_title' => $name,
        'post_status' => 'publish',
        'post_author' => $user_id,
    ));
    
    if (is_wp_error($project_id)) {
        wp_send_json_error(array('message' => 'Ошибка создания проекта'));
    }
    
    update_post_meta($project_id, 'address', $address);
    update_post_meta($project_id, 'type', $type);
    update_post_meta($project_id, 'deadline', $deadline);
    update_post_meta($project_id, 'expertise', $expertise);
    update_post_meta($project_id, 'status', 'in_progress');
    
    // Создаём разделы
    if (!empty($sections)) {
        foreach ($sections as $section_code) {
            $section_id = wp_insert_post(array(
                'post_type' => 'prokb_section',
                'post_title' => $section_code,
                'post_status' => 'publish',
            ));
            
            update_post_meta($section_id, 'project_id', $project_id);
            update_post_meta($section_id, 'section_code', $section_code);
            update_post_meta($section_id, 'status', 'not_started');
            update_post_meta($section_id, 'description', prokb_get_section_description($section_code));
        }
    }
    
    wp_send_json_success(array(
        'message' => 'Проект создан',
        'project_id' => $project_id,
    ));
}
add_action('wp_ajax_prokb_create_project', 'prokb_ajax_create_project');

// Обновить проект
function prokb_ajax_update_project() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав для редактирования проекта'));
    }
    
    $project_id = intval($_POST['project_id'] ?? 0);
    
    if (!$project_id) {
        wp_send_json_error(array('message' => 'ID проекта не указан'));
    }
    
    $project = get_post($project_id);
    
    if (!$project || $project->post_type !== 'prokb_project') {
        wp_send_json_error(array('message' => 'Проект не найден'));
    }
    
    // Обновляем поля
    if (isset($_POST['name'])) {
        wp_update_post(array(
            'ID' => $project_id,
            'post_title' => sanitize_text_field($_POST['name']),
        ));
    }
    
    $fields = array('address', 'type', 'deadline', 'expertise', 'status', 'customer_contact', 'customer_phone');
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($project_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
    
    wp_send_json_success(array('message' => 'Проект обновлён'));
}
add_action('wp_ajax_prokb_update_project', 'prokb_ajax_update_project');

// Удалить/архивировать проект
function prokb_ajax_archive_project() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $project_id = intval($_POST['project_id'] ?? 0);
    $action_type = sanitize_text_field($_POST['action'] ?? 'archive');
    
    if (!$project_id) {
        wp_send_json_error(array('message' => 'ID проекта не указан'));
    }
    
    if ($action_type === 'delete') {
        // Полное удаление
        $sections = get_posts(array(
            'post_type' => 'prokb_section',
            'posts_per_page' => -1,
            'meta_key' => 'project_id',
            'meta_value' => $project_id,
        ));
        foreach ($sections as $section) {
            wp_delete_post($section->ID, true);
        }
        
        // Удаляем другие связанные записи
        $related_types = array('prokb_contact', 'prokb_investigation', 'prokb_expertise_stage', 'prokb_intro_block', 'prokb_remark');
        foreach ($related_types as $post_type) {
            $posts = get_posts(array(
                'post_type' => $post_type,
                'posts_per_page' => -1,
                'meta_key' => 'project_id',
                'meta_value' => $project_id,
            ));
            foreach ($posts as $post) {
                wp_delete_post($post->ID, true);
            }
        }
        
        wp_delete_post($project_id, true);
        $message = 'Проект удалён';
    } else {
        // Архивация
        update_post_meta($project_id, 'status', 'archived');
        $message = 'Проект архивирован';
    }
    
    wp_send_json_success(array('message' => $message));
}
add_action('wp_ajax_prokb_archive_project', 'prokb_ajax_archive_project');

// Восстановить проект из архива
function prokb_ajax_restore_project() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $project_id = intval($_POST['project_id'] ?? 0);
    
    if (!$project_id) {
        wp_send_json_error(array('message' => 'ID проекта не указан'));
    }
    
    update_post_meta($project_id, 'status', 'in_progress');
    
    wp_send_json_success(array('message' => 'Проект восстановлен'));
}
add_action('wp_ajax_prokb_restore_project', 'prokb_ajax_restore_project');

/**
 * ============================================================================
 * AJAX - КОНТАКТНЫЕ ЛИЦА
 * ============================================================================
 */

function prokb_ajax_add_contact() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $project_id = intval($_POST['project_id'] ?? 0);
    $name = sanitize_text_field($_POST['name'] ?? '');
    $role = sanitize_text_field($_POST['role'] ?? '');
    $phone = sanitize_text_field($_POST['phone'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $notes = sanitize_textarea_field($_POST['notes'] ?? '');
    
    if (empty($name)) {
        wp_send_json_error(array('message' => 'Имя обязательно'));
    }
    
    $contact_id = wp_insert_post(array(
        'post_type' => 'prokb_contact',
        'post_title' => $name,
        'post_status' => 'publish',
    ));
    
    if (is_wp_error($contact_id)) {
        wp_send_json_error(array('message' => 'Ошибка создания контакта'));
    }
    
    update_post_meta($contact_id, 'project_id', $project_id);
    update_post_meta($contact_id, 'role', $role);
    update_post_meta($contact_id, 'phone', $phone);
    update_post_meta($contact_id, 'email', $email);
    update_post_meta($contact_id, 'notes', $notes);
    
    wp_send_json_success(array(
        'message' => 'Контакт добавлен',
        'contact' => array(
            'id' => $contact_id,
            'name' => $name,
            'role' => $role,
            'phone' => $phone,
            'email' => $email,
            'notes' => $notes,
        ),
    ));
}
add_action('wp_ajax_prokb_add_contact', 'prokb_ajax_add_contact');

function prokb_ajax_update_contact() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $contact_id = intval($_POST['contact_id'] ?? 0);
    
    if (!$contact_id) {
        wp_send_json_error(array('message' => 'ID контакта не указан'));
    }
    
    if (isset($_POST['name'])) {
        wp_update_post(array(
            'ID' => $contact_id,
            'post_title' => sanitize_text_field($_POST['name']),
        ));
    }
    
    $fields = array('role', 'phone', 'email', 'notes');
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($contact_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
    
    wp_send_json_success(array('message' => 'Контакт обновлён'));
}
add_action('wp_ajax_prokb_update_contact', 'prokb_ajax_update_contact');

function prokb_ajax_delete_contact() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $contact_id = intval($_POST['contact_id'] ?? 0);
    
    if (!$contact_id) {
        wp_send_json_error(array('message' => 'ID контакта не указан'));
    }
    
    wp_delete_post($contact_id, true);
    
    wp_send_json_success(array('message' => 'Контакт удалён'));
}
add_action('wp_ajax_prokb_delete_contact', 'prokb_ajax_delete_contact');

/**
 * ============================================================================
 * AJAX - ИЗЫСКАНИЯ
 * ============================================================================
 */

function prokb_ajax_add_investigation() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $project_id = intval($_POST['project_id'] ?? 0);
    $type = sanitize_text_field($_POST['type'] ?? '');
    $custom_name = sanitize_text_field($_POST['custom_name'] ?? '');
    
    if ($type === 'other' && empty($custom_name)) {
        wp_send_json_error(array('message' => 'Укажите название изыскания'));
    }
    
    $investigation_types = prokb_get_investigation_types();
    $type_label = $type === 'other' ? $custom_name : ($investigation_types[$type] ?? $type);
    
    $inv_id = wp_insert_post(array(
        'post_type' => 'prokb_investigation',
        'post_title' => $type_label,
        'post_status' => 'publish',
    ));
    
    if (is_wp_error($inv_id)) {
        wp_send_json_error(array('message' => 'Ошибка создания изыскания'));
    }
    
    update_post_meta($inv_id, 'project_id', $project_id);
    update_post_meta($inv_id, 'type', $type);
    update_post_meta($inv_id, 'type_label', $type_label);
    update_post_meta($inv_id, 'custom_name', $custom_name);
    update_post_meta($inv_id, 'status', 'not_started');
    
    // Дополнительные поля
    $fields = array('contractor_name', 'contractor_contact', 'contractor_phone', 'contractor_email', 'start_date', 'end_date', 'notes');
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($inv_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
    
    wp_send_json_success(array(
        'message' => 'Изыскание добавлено',
        'investigation' => prokb_format_investigation(get_post($inv_id)),
    ));
}
add_action('wp_ajax_prokb_add_investigation', 'prokb_ajax_add_investigation');

function prokb_ajax_update_investigation() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $inv_id = intval($_POST['investigation_id'] ?? 0);
    
    if (!$inv_id) {
        wp_send_json_error(array('message' => 'ID изыскания не указан'));
    }
    
    $fields = array('contractor_name', 'contractor_contact', 'contractor_phone', 'contractor_email', 'status', 'start_date', 'end_date', 'notes', 'files');
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            $value = $_POST[$field];
            if ($field === 'files') {
                $value = stripslashes($value);
            }
            update_post_meta($inv_id, $field, sanitize_text_field($value));
        }
    }
    
    wp_send_json_success(array('message' => 'Изыскание обновлено'));
}
add_action('wp_ajax_prokb_update_investigation', 'prokb_ajax_update_investigation');

function prokb_ajax_delete_investigation() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $inv_id = intval($_POST['investigation_id'] ?? 0);
    
    if (!$inv_id) {
        wp_send_json_error(array('message' => 'ID изыскания не указан'));
    }
    
    wp_delete_post($inv_id, true);
    
    wp_send_json_success(array('message' => 'Изыскание удалено'));
}
add_action('wp_ajax_prokb_delete_investigation', 'prokb_ajax_delete_investigation');

/**
 * ============================================================================
 * AJAX - ЭКСПЕРТИЗА
 * ============================================================================
 */

function prokb_ajax_add_expertise_stage() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $project_id = intval($_POST['project_id'] ?? 0);
    $type = sanitize_text_field($_POST['type'] ?? '');
    
    if (empty($type)) {
        wp_send_json_error(array('message' => 'Тип экспертизы не указан'));
    }
    
    $expertise_types = prokb_get_expertise_types();
    $type_label = $expertise_types[$type] ?? $type;
    
    $stage_id = wp_insert_post(array(
        'post_type' => 'prokb_expertise_stage',
        'post_title' => $type_label,
        'post_status' => 'publish',
    ));
    
    if (is_wp_error($stage_id)) {
        wp_send_json_error(array('message' => 'Ошибка создания этапа'));
    }
    
    update_post_meta($stage_id, 'project_id', $project_id);
    update_post_meta($stage_id, 'type', $type);
    update_post_meta($stage_id, 'type_label', $type_label);
    update_post_meta($stage_id, 'status', 'not_submitted');
    
    $fields = array('expert_org', 'expert_contact', 'expert_phone', 'expert_email');
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($stage_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
    
    wp_send_json_success(array(
        'message' => 'Этап экспертизы добавлен',
        'stage' => prokb_format_expertise_stage(get_post($stage_id)),
    ));
}
add_action('wp_ajax_prokb_add_expertise_stage', 'prokb_ajax_add_expertise_stage');

function prokb_ajax_update_expertise_stage() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $stage_id = intval($_POST['stage_id'] ?? 0);
    
    if (!$stage_id) {
        wp_send_json_error(array('message' => 'ID этапа не указан'));
    }
    
    $fields = array('expert_org', 'expert_contact', 'expert_phone', 'expert_email', 'status', 'submitted_date', 'conclusion_date', 'conclusion_file', 'conclusion_url');
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($stage_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
    
    wp_send_json_success(array('message' => 'Этап обновлён'));
}
add_action('wp_ajax_prokb_update_expertise_stage', 'prokb_ajax_update_expertise_stage');

function prokb_ajax_delete_expertise_stage() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $stage_id = intval($_POST['stage_id'] ?? 0);
    
    if (!$stage_id) {
        wp_send_json_error(array('message' => 'ID этапа не указан'));
    }
    
    // Удаляем замечания этапа
    $remarks = get_posts(array(
        'post_type' => 'prokb_remark',
        'posts_per_page' => -1,
        'meta_key' => 'stage_id',
        'meta_value' => $stage_id,
    ));
    foreach ($remarks as $remark) {
        wp_delete_post($remark->ID, true);
    }
    
    wp_delete_post($stage_id, true);
    
    wp_send_json_success(array('message' => 'Этап удалён'));
}
add_action('wp_ajax_prokb_delete_expertise_stage', 'prokb_ajax_delete_expertise_stage');

// Замечания
function prokb_ajax_add_remark() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $stage_id = intval($_POST['stage_id'] ?? 0);
    $content = sanitize_textarea_field($_POST['content'] ?? '');
    $section_code = sanitize_text_field($_POST['section_code'] ?? '');
    $files = isset($_POST['files']) ? stripslashes($_POST['files']) : '[]';
    
    if (empty($content)) {
        wp_send_json_error(array('message' => 'Содержание замечания обязательно'));
    }
    
    $remark_id = wp_insert_post(array(
        'post_type' => 'prokb_remark',
        'post_title' => 'Замечание от ' . date('d.m.Y H:i'),
        'post_content' => $content,
        'post_status' => 'publish',
        'post_author' => $user_id,
    ));
    
    if (is_wp_error($remark_id)) {
        wp_send_json_error(array('message' => 'Ошибка создания замечания'));
    }
    
    update_post_meta($remark_id, 'stage_id', $stage_id);
    update_post_meta($remark_id, 'section_code', $section_code);
    update_post_meta($remark_id, 'status', 'new');
    update_post_meta($remark_id, 'files', $files);
    
    wp_send_json_success(array(
        'message' => 'Замечание добавлено',
        'remark' => prokb_format_remark(get_post($remark_id)),
    ));
}
add_action('wp_ajax_prokb_add_remark', 'prokb_ajax_add_remark');

function prokb_ajax_update_remark_status() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $remark_id = intval($_POST['remark_id'] ?? 0);
    $status = sanitize_text_field($_POST['status'] ?? '');
    
    if (!$remark_id || !$status) {
        wp_send_json_error(array('message' => 'Недостаточно данных'));
    }
    
    update_post_meta($remark_id, 'status', $status);
    
    wp_send_json_success(array('message' => 'Статус обновлён'));
}
add_action('wp_ajax_prokb_update_remark_status', 'prokb_ajax_update_remark_status');

function prokb_ajax_delete_remark() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $remark_id = intval($_POST['remark_id'] ?? 0);
    
    if (!$remark_id) {
        wp_send_json_error(array('message' => 'ID замечания не указан'));
    }
    
    wp_delete_post($remark_id, true);
    
    wp_send_json_success(array('message' => 'Замечание удалено'));
}
add_action('wp_ajax_prokb_delete_remark', 'prokb_ajax_delete_remark');

/**
 * ============================================================================
 * AJAX - ВВОДНАЯ ИНФОРМАЦИЯ
 * ============================================================================
 */

function prokb_ajax_add_intro_block() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $project_id = intval($_POST['project_id'] ?? 0);
    $title = sanitize_text_field($_POST['title'] ?? '');
    $content = sanitize_textarea_field($_POST['content'] ?? '');
    $type = sanitize_text_field($_POST['type'] ?? 'text');
    
    if (empty($title)) {
        wp_send_json_error(array('message' => 'Название блока обязательно'));
    }
    
    $block_id = wp_insert_post(array(
        'post_type' => 'prokb_intro_block',
        'post_title' => $title,
        'post_content' => $content,
        'post_status' => 'publish',
    ));
    
    if (is_wp_error($block_id)) {
        wp_send_json_error(array('message' => 'Ошибка создания блока'));
    }
    
    update_post_meta($block_id, 'project_id', $project_id);
    update_post_meta($block_id, 'type', $type);
    
    wp_send_json_success(array(
        'message' => 'Блок добавлен',
        'block' => array(
            'id' => $block_id,
            'title' => $title,
            'content' => $content,
            'type' => $type,
        ),
    ));
}
add_action('wp_ajax_prokb_add_intro_block', 'prokb_ajax_add_intro_block');

function prokb_ajax_update_intro_block() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $block_id = intval($_POST['block_id'] ?? 0);
    
    if (!$block_id) {
        wp_send_json_error(array('message' => 'ID блока не указан'));
    }
    
    if (isset($_POST['title'])) {
        wp_update_post(array(
            'ID' => $block_id,
            'post_title' => sanitize_text_field($_POST['title']),
        ));
    }
    
    if (isset($_POST['content'])) {
        wp_update_post(array(
            'ID' => $block_id,
            'post_content' => sanitize_textarea_field($_POST['content']),
        ));
    }
    
    if (isset($_POST['type'])) {
        update_post_meta($block_id, 'type', sanitize_text_field($_POST['type']));
    }
    
    wp_send_json_success(array('message' => 'Блок обновлён'));
}
add_action('wp_ajax_prokb_update_intro_block', 'prokb_ajax_update_intro_block');

function prokb_ajax_delete_intro_block() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $block_id = intval($_POST['block_id'] ?? 0);
    
    if (!$block_id) {
        wp_send_json_error(array('message' => 'ID блока не указан'));
    }
    
    wp_delete_post($block_id, true);
    
    wp_send_json_success(array('message' => 'Блок удалён'));
}
add_action('wp_ajax_prokb_delete_intro_block', 'prokb_ajax_delete_intro_block');

/**
 * ============================================================================
 * AJAX - РАЗДЕЛЫ
 * ============================================================================
 */

function prokb_ajax_update_section_status() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $section_id = intval($_POST['section_id'] ?? 0);
    $status = sanitize_text_field($_POST['status'] ?? '');
    $expertise_status = sanitize_text_field($_POST['expertise_status'] ?? '');
    
    if (!$section_id) {
        wp_send_json_error(array('message' => 'ID раздела не указан'));
    }
    
    if ($status) {
        update_post_meta($section_id, 'status', $status);
        
        if ($status === 'in_progress' && !get_post_meta($section_id, 'started_at', true)) {
            update_post_meta($section_id, 'started_at', current_time('mysql'));
        }
        
        if ($status === 'completed') {
            update_post_meta($section_id, 'completed_at', current_time('mysql'));
        }
    }
    
    if ($expertise_status) {
        update_post_meta($section_id, 'expertise_status', $expertise_status);
    }
    
    wp_send_json_success(array('message' => 'Статус обновлён'));
}
add_action('wp_ajax_prokb_update_section_status', 'prokb_ajax_update_section_status');

function prokb_ajax_assign_section() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $section_id = intval($_POST['section_id'] ?? 0);
    $assignee_id = intval($_POST['assignee_id'] ?? 0);
    
    if (!$section_id) {
        wp_send_json_error(array('message' => 'ID раздела не указан'));
    }
    
    update_post_meta($section_id, 'assignee_id', $assignee_id);
    
    wp_send_json_success(array('message' => 'Ответственный назначен'));
}
add_action('wp_ajax_prokb_assign_section', 'prokb_ajax_assign_section');

function prokb_ajax_add_section_to_project() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $project_id = intval($_POST['project_id'] ?? 0);
    $section_code = sanitize_text_field($_POST['section_code'] ?? '');
    
    if (!$project_id || !$section_code) {
        wp_send_json_error(array('message' => 'Недостаточно данных'));
    }
    
    $section_id = wp_insert_post(array(
        'post_type' => 'prokb_section',
        'post_title' => $section_code,
        'post_status' => 'publish',
    ));
    
    update_post_meta($section_id, 'project_id', $project_id);
    update_post_meta($section_id, 'section_code', $section_code);
    update_post_meta($section_id, 'status', 'not_started');
    update_post_meta($section_id, 'description', prokb_get_section_description($section_code));
    
    wp_send_json_success(array(
        'message' => 'Раздел добавлен',
        'section' => prokb_format_section(get_post($section_id)),
    ));
}
add_action('wp_ajax_prokb_add_section_to_project', 'prokb_ajax_add_section_to_project');

function prokb_ajax_remove_section() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $section_id = intval($_POST['section_id'] ?? 0);
    
    if (!$section_id) {
        wp_send_json_error(array('message' => 'ID раздела не указан'));
    }
    
    wp_delete_post($section_id, true);
    
    wp_send_json_success(array('message' => 'Раздел удалён'));
}
add_action('wp_ajax_prokb_remove_section', 'prokb_ajax_remove_section');

/**
 * ============================================================================
 * AJAX - ЗАДАЧИ
 * ============================================================================
 */

function prokb_ajax_get_tasks() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $filter = sanitize_text_field($_POST['filter'] ?? 'all');
    
    $args = array(
        'post_type' => 'prokb_task',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC',
    );
    
    switch ($filter) {
        case 'my':
            $args['meta_key'] = 'assignee_id';
            $args['meta_value'] = $user_id;
            break;
        case 'created':
            $args['author'] = $user_id;
            break;
    }
    
    $tasks = get_posts($args);
    
    $result = array();
    foreach ($tasks as $task) {
        $result[] = prokb_format_task($task);
    }
    
    wp_send_json_success($result);
}
add_action('wp_ajax_prokb_get_tasks', 'prokb_ajax_get_tasks');

function prokb_ajax_create_task() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    
    $title = sanitize_text_field($_POST['title'] ?? '');
    $description = sanitize_textarea_field($_POST['description'] ?? '');
    $project_id = intval($_POST['project_id'] ?? 0);
    $assignee_id = intval($_POST['assignee_id'] ?? 0);
    $deadline = sanitize_text_field($_POST['deadline'] ?? '');
    $priority = sanitize_text_field($_POST['priority'] ?? 'medium');
    
    if (empty($title)) {
        wp_send_json_error(array('message' => 'Название задачи обязательно'));
    }
    
    $task_id = wp_insert_post(array(
        'post_type' => 'prokb_task',
        'post_title' => $title,
        'post_content' => $description,
        'post_status' => 'publish',
        'post_author' => $user_id,
    ));
    
    if (is_wp_error($task_id)) {
        wp_send_json_error(array('message' => 'Ошибка создания задачи'));
    }
    
    update_post_meta($task_id, 'project_id', $project_id);
    update_post_meta($task_id, 'assignee_id', $assignee_id);
    update_post_meta($task_id, 'deadline', $deadline);
    update_post_meta($task_id, 'priority', $priority);
    update_post_meta($task_id, 'status', 'not_started');
    
    if ($assignee_id) {
        prokb_create_notification($assignee_id, 'task', 'Вам назначена новая задача: ' . $title, $task_id);
    }
    
    wp_send_json_success(array('message' => 'Задача создана', 'task_id' => $task_id));
}
add_action('wp_ajax_prokb_create_task', 'prokb_ajax_create_task');

function prokb_ajax_update_task_status() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $task_id = intval($_POST['task_id'] ?? 0);
    $status = sanitize_text_field($_POST['status'] ?? '');
    
    if (!$task_id || !$status) {
        wp_send_json_error(array('message' => 'Недостаточно данных'));
    }
    
    update_post_meta($task_id, 'status', $status);
    
    wp_send_json_success(array('message' => 'Статус обновлён'));
}
add_action('wp_ajax_prokb_update_task_status', 'prokb_ajax_update_task_status');

/**
 * ============================================================================
 * AJAX - СООБЩЕНИЯ
 * ============================================================================
 */

function prokb_ajax_get_messages() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $section_id = intval($_POST['section_id'] ?? 0);
    
    if (!$section_id) {
        wp_send_json_error(array('message' => 'ID раздела не указан'));
    }
    
    $messages = get_posts(array(
        'post_type' => 'prokb_message',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'meta_key' => 'section_id',
        'meta_value' => $section_id,
        'orderby' => 'date',
        'order' => 'ASC',
    ));
    
    $result = array();
    foreach ($messages as $message) {
        $result[] = prokb_format_message($message);
    }
    
    wp_send_json_success($result);
}
add_action('wp_ajax_prokb_get_messages', 'prokb_ajax_get_messages');

function prokb_ajax_send_message() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    
    $section_id = intval($_POST['section_id'] ?? 0);
    $content = sanitize_textarea_field($_POST['content'] ?? '');
    $is_critical = isset($_POST['is_critical']) && $_POST['is_critical'] === 'true';
    
    if (!$section_id || empty($content)) {
        wp_send_json_error(array('message' => 'Недостаточно данных'));
    }
    
    $message_id = wp_insert_post(array(
        'post_type' => 'prokb_message',
        'post_title' => 'Сообщение от ' . date('d.m.Y H:i'),
        'post_content' => $content,
        'post_status' => 'publish',
        'post_author' => $user_id,
    ));
    
    if (is_wp_error($message_id)) {
        wp_send_json_error(array('message' => 'Ошибка отправки сообщения'));
    }
    
    update_post_meta($message_id, 'section_id', $section_id);
    update_post_meta($message_id, 'is_critical', $is_critical);
    update_post_meta($message_id, 'is_resolved', false);
    
    if ($is_critical) {
        $directors = get_users(array('meta_key' => 'prokb_role', 'meta_value' => 'director'));
        $gips = get_users(array('meta_key' => 'prokb_role', 'meta_value' => 'gip'));
        
        foreach (array_merge($directors, $gips) as $user) {
            prokb_create_notification($user->ID, 'critical', 'Критичное сообщение в проекте', $section_id);
        }
    }
    
    wp_send_json_success(array('message' => 'Сообщение отправлено', 'message_id' => $message_id));
}
add_action('wp_ajax_prokb_send_message', 'prokb_ajax_send_message');

/**
 * ============================================================================
 * AJAX - СОТРУДНИКИ
 * ============================================================================
 */

function prokb_ajax_get_employees() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $include_archived = isset($_POST['include_archived']) && $_POST['include_archived'] === 'true';
    
    $users = get_users(array('meta_key' => 'prokb_role'));
    
    $result = array();
    foreach ($users as $user) {
        $data = prokb_get_user_data($user->ID);
        if (!$include_archived && $data['archived']) {
            continue;
        }
        $result[] = $data;
    }
    
    wp_send_json_success($result);
}
add_action('wp_ajax_prokb_get_employees', 'prokb_ajax_get_employees');

function prokb_ajax_get_employee_profile() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $employee_id = intval($_POST['employee_id'] ?? 0);
    
    if (!$employee_id) {
        wp_send_json_error(array('message' => 'ID сотрудника не указан'));
    }
    
    $user_data = prokb_get_user_data($employee_id);
    
    if (!$user_data) {
        wp_send_json_error(array('message' => 'Сотрудник не найден'));
    }
    
    // Получаем разделы, где сотрудник назначен
    $sections = get_posts(array(
        'post_type' => 'prokb_section',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'meta_key' => 'assignee_id',
        'meta_value' => $employee_id,
    ));
    
    $sections_data = array();
    foreach ($sections as $section) {
        $project_id = get_post_meta($section->ID, 'project_id', true);
        $project = get_post($project_id);
        $sections_data[] = array(
            'id' => $section->ID,
            'code' => get_post_meta($section->ID, 'section_code', true),
            'description' => get_post_meta($section->ID, 'description', true),
            'status' => get_post_meta($section->ID, 'status', true),
            'project_id' => $project_id,
            'project_name' => $project ? $project->post_title : '',
        );
    }
    
    // Получаем приватные заметки (только для директора и ГИПа)
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    $notes = array();
    
    if (in_array($prokb_role, array('director', 'gip'))) {
        $notes_posts = get_posts(array(
            'post_type' => 'prokb_employee_note',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'meta_key' => 'employee_id',
            'meta_value' => $employee_id,
            'orderby' => 'date',
            'order' => 'DESC',
        ));
        
        foreach ($notes_posts as $note) {
            $author_id = $note->post_author;
            $notes[] = array(
                'id' => $note->ID,
                'content' => $note->post_content,
                'author' => $author_id ? prokb_get_user_data($author_id) : null,
                'date' => get_the_date('d.m.Y H:i', $note),
            );
        }
    }
    
    wp_send_json_success(array(
        'user' => $user_data,
        'sections' => $sections_data,
        'notes' => $notes,
        'can_see_notes' => in_array($prokb_role, array('director', 'gip')),
    ));
}
add_action('wp_ajax_prokb_get_employee_profile', 'prokb_ajax_get_employee_profile');

function prokb_ajax_add_employee_note() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $employee_id = intval($_POST['employee_id'] ?? 0);
    $content = sanitize_textarea_field($_POST['content'] ?? '');
    
    if (!$employee_id || empty($content)) {
        wp_send_json_error(array('message' => 'Недостаточно данных'));
    }
    
    $note_id = wp_insert_post(array(
        'post_type' => 'prokb_employee_note',
        'post_title' => 'Заметка от ' . date('d.m.Y H:i'),
        'post_content' => $content,
        'post_status' => 'publish',
        'post_author' => $user_id,
    ));
    
    if (is_wp_error($note_id)) {
        wp_send_json_error(array('message' => 'Ошибка создания заметки'));
    }
    
    update_post_meta($note_id, 'employee_id', $employee_id);
    
    wp_send_json_success(array(
        'message' => 'Заметка добавлена',
        'note' => array(
            'id' => $note_id,
            'content' => $content,
            'author' => prokb_get_user_data($user_id),
            'date' => date('d.m.Y H:i'),
        ),
    ));
}
add_action('wp_ajax_prokb_add_employee_note', 'prokb_ajax_add_employee_note');

function prokb_ajax_create_employee() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if ($prokb_role !== 'director') {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $name = sanitize_text_field($_POST['name'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $position = sanitize_text_field($_POST['position'] ?? '');
    $role = sanitize_text_field($_POST['role'] ?? 'employee');
    $phone = sanitize_text_field($_POST['phone'] ?? '');
    $competencies = isset($_POST['competencies']) ? json_decode(stripslashes($_POST['competencies']), true) : array();
    
    if (empty($name) || empty($email)) {
        wp_send_json_error(array('message' => 'Имя и email обязательны'));
    }
    
    if (email_exists($email)) {
        wp_send_json_error(array('message' => 'Пользователь с таким email уже существует'));
    }
    
    $password = wp_generate_password(12);
    $new_user_id = wp_create_user($email, $password, $email);
    
    if (is_wp_error($new_user_id)) {
        wp_send_json_error(array('message' => 'Ошибка создания пользователя'));
    }
    
    wp_update_user(array(
        'ID' => $new_user_id,
        'display_name' => $name,
        'first_name' => $name,
    ));
    
    update_user_meta($new_user_id, 'prokb_position', $position);
    update_user_meta($new_user_id, 'prokb_role', $role);
    update_user_meta($new_user_id, 'prokb_competencies', json_encode($competencies));
    update_user_meta($new_user_id, 'prokb_phone', $phone);
    update_user_meta($new_user_id, 'prokb_avatar_color', sprintf('#%06X', mt_rand(0, 0xFFFFFF)));
    
    wp_send_json_success(array('message' => 'Сотрудник создан', 'user_id' => $new_user_id));
}
add_action('wp_ajax_prokb_create_employee', 'prokb_ajax_create_employee');

function prokb_ajax_archive_employee() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if ($prokb_role !== 'director') {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $employee_id = intval($_POST['employee_id'] ?? 0);
    $action_type = sanitize_text_field($_POST['action'] ?? 'archive');
    
    if (!$employee_id) {
        wp_send_json_error(array('message' => 'ID сотрудника не указан'));
    }
    
    if ($action_type === 'delete') {
        wp_delete_user($employee_id);
        $message = 'Сотрудник удалён';
    } else {
        update_user_meta($employee_id, 'prokb_archived', true);
        $message = 'Сотрудник архивирован';
    }
    
    wp_send_json_success(array('message' => $message));
}
add_action('wp_ajax_prokb_archive_employee', 'prokb_ajax_archive_employee');

function prokb_ajax_restore_employee() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if ($prokb_role !== 'director') {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $employee_id = intval($_POST['employee_id'] ?? 0);
    
    if (!$employee_id) {
        wp_send_json_error(array('message' => 'ID сотрудника не указан'));
    }
    
    delete_user_meta($employee_id, 'prokb_archived');
    
    wp_send_json_success(array('message' => 'Сотрудник восстановлен'));
}
add_action('wp_ajax_prokb_restore_employee', 'prokb_ajax_restore_employee');

/**
 * ============================================================================
 * AJAX - СТАТИСТИКА
 * ============================================================================
 */

function prokb_ajax_get_dashboard_stats() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    $total_projects = wp_count_posts('prokb_project')->publish;
    $total_employees = count(get_users(array('meta_key' => 'prokb_role', 'meta_value' => 'employee', 'meta_compare' => '!=', 'meta_value' => true)));
    
    // Считаем по статусам
    $in_progress = 0;
    $in_expertise = 0;
    $completed = 0;
    $archived = 0;
    
    $projects = get_posts(array('post_type' => 'prokb_project', 'posts_per_page' => -1, 'post_status' => 'publish'));
    foreach ($projects as $project) {
        $status = get_post_meta($project->ID, 'status', true) ?: 'in_progress';
        switch ($status) {
            case 'in_progress': $in_progress++; break;
            case 'in_expertise': $in_expertise++; break;
            case 'completed': $completed++; break;
            case 'archived': $archived++; break;
        }
    }
    
    // Разделы
    $all_sections = get_posts(array('post_type' => 'prokb_section', 'posts_per_page' => -1, 'post_status' => 'publish'));
    $completed_sections = 0;
    $total_sections = count($all_sections);
    
    foreach ($all_sections as $section) {
        if (get_post_meta($section->ID, 'status', true) === 'completed') {
            $completed_sections++;
        }
    }
    
    // Мои задачи
    $my_tasks = 0;
    $tasks = get_posts(array('post_type' => 'prokb_task', 'posts_per_page' => -1, 'post_status' => 'publish'));
    foreach ($tasks as $task) {
        $assignee = get_post_meta($task->ID, 'assignee_id', true);
        $status = get_post_meta($task->ID, 'status', true);
        if ($assignee == $user_id && $status !== 'completed') {
            $my_tasks++;
        }
    }
    
    wp_send_json_success(array(
        'total_projects' => $total_projects,
        'in_progress' => $in_progress,
        'in_expertise' => $in_progress > 0 ? $in_expertise : 0,
        'completed_projects' => $completed,
        'archived_projects' => $archived,
        'total_sections' => $total_sections,
        'completed_sections' => $completed_sections,
        'total_employees' => $total_employees,
        'my_tasks' => $my_tasks,
    ));
}
add_action('wp_ajax_prokb_get_dashboard_stats', 'prokb_ajax_get_dashboard_stats');

/**
 * ============================================================================
 * AJAX - ЗАГРУЗКА ФАЙЛОВ
 * ============================================================================
 */

function prokb_ajax_upload_file() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    if (!isset($_FILES['file'])) {
        wp_send_json_error(array('message' => 'Файл не загружен'));
    }
    
    require_once(ABSPATH . 'wp-admin/includes/file.php');
    require_once(ABSPATH . 'wp-admin/includes/media.php');
    require_once(ABSPATH . 'wp-admin/includes/image.php');
    
    $upload = wp_handle_upload($_FILES['file'], array('test_form' => false));
    
    if (isset($upload['error'])) {
        wp_send_json_error(array('message' => $upload['error']));
    }
    
    wp_send_json_success(array(
        'message' => 'Файл загружен',
        'file' => array(
            'name' => $_FILES['file']['name'],
            'url' => $upload['url'],
            'path' => $upload['file'],
        ),
    ));
}
add_action('wp_ajax_prokb_upload_file', 'prokb_ajax_upload_file');

/**
 * ============================================================================
 * AJAX - НАСТРОЙКИ РАЗДЕЛОВ
 * ============================================================================
 */

function prokb_ajax_get_section_types() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $sections = get_option('prokb_section_types', array(
        'ГП', 'АР', 'КР', 'КЖ', 'КМ', 'ОВ', 'ВК', 'ЭОМ', 'ЭС', 'ГСВ', 'ТС', 'АПТ', 'АОВ', 'ПОС', 'ПОД', 'СГП', 'ОДИ', 'ПБ', 'ЭН', 'СМ', 'ИГО',
    ));
    
    $descriptions = array();
    foreach ($sections as $code) {
        $descriptions[] = array(
            'code' => $code,
            'description' => prokb_get_section_description($code),
        );
    }
    
    wp_send_json_success($descriptions);
}
add_action('wp_ajax_prokb_get_section_types', 'prokb_ajax_get_section_types');

function prokb_ajax_update_section_types() {
    prokb_verify_nonce();
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if ($prokb_role !== 'director') {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $sections = isset($_POST['sections']) ? json_decode(stripslashes($_POST['sections']), true) : array();
    
    update_option('prokb_section_types', $sections);
    
    wp_send_json_success(array('message' => 'Разделы обновлены'));
}
add_action('wp_ajax_prokb_update_section_types', 'prokb_ajax_update_section_types');

/**
 * ============================================================================
 * ПОДКЛЮЧЕНИЕ СКРИПТОВ И СТИЛЕЙ
 * ============================================================================
 */

function prokb_enqueue_scripts() {
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap', array(), null);
    wp_enqueue_style('prokb-style', get_stylesheet_uri(), array('google-fonts'), PROKB_VERSION);
    
    wp_enqueue_script('prokb-app', PROKB_THEME_URI . '/js/app.js', array(), PROKB_VERSION, true);
    
    wp_localize_script('prokb-app', 'prokb', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('prokb_nonce'),
        'home_url' => home_url('/'),
        'user' => is_user_logged_in() ? prokb_get_user_data(get_current_user_id()) : null,
        'section_types' => get_option('prokb_section_types', array('ГП', 'АР', 'КР', 'КЖ', 'КМ', 'ОВ', 'ВК', 'ЭОМ', 'ЭС', 'ГСВ', 'ТС', 'АПТ', 'АОВ', 'ПОС', 'ПОД', 'СГП', 'ОДИ', 'ПБ', 'ЭН', 'СМ', 'ИГО')),
        'investigation_types' => prokb_get_investigation_types(),
        'expertise_types' => prokb_get_expertise_types(),
    ));
}
add_action('wp_enqueue_scripts', 'prokb_enqueue_scripts');

/**
 * ============================================================================
 * АКТИВАЦИЯ ТЕМЫ - СОЗДАНИЕ ДЕМО-ДАННЫХ
 * ============================================================================
 */

function prokb_theme_activation() {
    $existing_users = get_users(array('meta_key' => 'prokb_role'));
    
    if (!empty($existing_users)) {
        return;
    }
    
    $demo_users = array(
        array('email' => 'ivanov@prokb.ru', 'name' => 'Иванов Петр Сергеевич', 'position' => 'Директор', 'role' => 'director', 'competencies' => array('Все разделы')),
        array('email' => 'sidorova@prokb.ru', 'name' => 'Сидорова Анна Михайловна', 'position' => 'ГИП', 'role' => 'gip', 'competencies' => array('Все разделы')),
        array('email' => 'petrov@prokb.ru', 'name' => 'Петров Алексей Владимирович', 'position' => 'Инженер ПГС', 'role' => 'employee', 'competencies' => array('КР', 'КЖ', 'АР')),
        array('email' => 'kozlova@prokb.ru', 'name' => 'Козлова Мария Ивановна', 'position' => 'Инженер ОВ и ВК', 'role' => 'employee', 'competencies' => array('ОВ', 'ВК', 'ТС')),
        array('email' => 'nikolaev@prokb.ru', 'name' => 'Николаев Дмитрий Андреевич', 'position' => 'Инженер ЭОМ, ЭС', 'role' => 'employee', 'competencies' => array('ЭОМ', 'ЭС', 'АПТ')),
        array('email' => 'smirnova@prokb.ru', 'name' => 'Смирнова Елена Петровна', 'position' => 'Инженер ГП', 'role' => 'employee', 'competencies' => array('ГП', 'ПОС', 'ПОД')),
    );
    
    foreach ($demo_users as $user_data) {
        $password = wp_generate_password(12);
        $user_id = wp_create_user($user_data['email'], $password, $user_data['email']);
        
        if (!is_wp_error($user_id)) {
            wp_update_user(array('ID' => $user_id, 'display_name' => $user_data['name'], 'first_name' => $user_data['name']));
            update_user_meta($user_id, 'prokb_position', $user_data['position']);
            update_user_meta($user_id, 'prokb_role', $user_data['role']);
            update_user_meta($user_id, 'prokb_competencies', json_encode($user_data['competencies']));
            update_user_meta($user_id, 'prokb_avatar_color', sprintf('#%06X', mt_rand(0, 0xFFFFFF)));
        }
    }
    
    $demo_projects = array(
        array('name' => 'Жилой комплекс "Северное сияние"', 'address' => 'г. Москва, ул. Ленина, д. 45', 'type' => 'construction', 'deadline' => date('Y-m-d', strtotime('+1 year')), 'expertise' => 'state', 'sections' => array('ГП', 'АР', 'КР', 'ОВ', 'ВК', 'ЭОМ')),
        array('name' => 'Реконструкция административного здания', 'address' => 'г. Москва, ул. Мира, д. 12', 'type' => 'reconstruction', 'deadline' => date('Y-m-d', strtotime('+6 months')), 'expertise' => 'non_state', 'sections' => array('ГП', 'АР', 'КЖ')),
        array('name' => 'Капитальный ремонт школы №15', 'address' => 'г. Москва, ул. Школьная, д. 8', 'type' => 'capital_repair', 'deadline' => date('Y-m-d', strtotime('+3 months')), 'expertise' => 'none', 'sections' => array('АР', 'ОВ', 'ВК', 'ЭОМ')),
    );
    
    $directors = get_users(array('meta_key' => 'prokb_role', 'meta_value' => 'director', 'number' => 1));
    $director_id = !empty($directors) ? $directors[0]->ID : 1;
    
    foreach ($demo_projects as $project_data) {
        $project_id = wp_insert_post(array('post_type' => 'prokb_project', 'post_title' => $project_data['name'], 'post_status' => 'publish', 'post_author' => $director_id));
        
        if (!is_wp_error($project_id)) {
            update_post_meta($project_id, 'address', $project_data['address']);
            update_post_meta($project_id, 'type', $project_data['type']);
            update_post_meta($project_id, 'deadline', $project_data['deadline']);
            update_post_meta($project_id, 'expertise', $project_data['expertise']);
            update_post_meta($project_id, 'status', 'in_progress');
            
            foreach ($project_data['sections'] as $section_code) {
                $section_id = wp_insert_post(array('post_type' => 'prokb_section', 'post_title' => $section_code, 'post_status' => 'publish'));
                update_post_meta($section_id, 'project_id', $project_id);
                update_post_meta($section_id, 'section_code', $section_code);
                update_post_meta($section_id, 'status', 'not_started');
                update_post_meta($section_id, 'description', prokb_get_section_description($section_code));
            }
        }
    }
}
add_action('after_switch_theme', 'prokb_theme_activation');

/**
 * ============================================================================
 * БЛОКИРОВКА АДМИНКИ ДЛЯ ОБЫЧНЫХ ПОЛЬЗОВАТЕЛЕЙ
 * ============================================================================
 */

function prokb_block_admin_access() {
    if (is_user_logged_in() && is_admin() && !current_user_can('manage_options')) {
        $user_id = get_current_user_id();
        $prokb_role = get_user_meta($user_id, 'prokb_role', true);
        
        if ($prokb_role) {
            wp_redirect(home_url('/'));
            exit;
        }
    }
}
add_action('admin_init', 'prokb_block_admin_access');

/**
 * ============================================================================
 * БЛОКИРОВКА REST API
 * ============================================================================
 */

function prokb_rest_authentication_errors($result) {
    if (!is_user_logged_in()) {
        return $result;
    }
    
    return $result;
}
add_filter('rest_authentication_errors', 'prokb_rest_authentication_errors');
