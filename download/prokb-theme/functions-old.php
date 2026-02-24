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
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'prokb'),
    ));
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
            'name'               => __('Проекты', 'prokb'),
            'singular_name'      => __('Проект', 'prokb'),
            'add_new'            => __('Добавить проект', 'prokb'),
            'add_new_item'       => __('Добавить новый проект', 'prokb'),
            'edit_item'          => __('Редактировать проект', 'prokb'),
            'new_item'           => __('Новый проект', 'prokb'),
            'view_item'          => __('Просмотреть проект', 'prokb'),
            'search_items'       => __('Искать проекты', 'prokb'),
            'not_found'          => __('Проекты не найдены', 'prokb'),
            'not_found_in_trash' => __('В корзине проекты не найдены', 'prokb'),
        ),
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => true,
        'show_in_menu'        => false,
        'query_var'           => false,
        'capability_type'     => 'post',
        'has_archive'         => false,
        'hierarchical'        => false,
        'supports'            => array('title', 'author', 'custom-fields'),
        'show_in_rest'        => false,
    ));
    
    // Разделы проектов
    register_post_type('prokb_section', array(
        'labels' => array(
            'name'               => __('Разделы проектов', 'prokb'),
            'singular_name'      => __('Раздел', 'prokb'),
        ),
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => false,
        'show_in_menu'        => false,
        'supports'            => array('title', 'custom-fields'),
        'show_in_rest'        => false,
    ));
    
    // Сотрудники
    register_post_type('prokb_employee', array(
        'labels' => array(
            'name'               => __('Сотрудники', 'prokb'),
            'singular_name'      => __('Сотрудник', 'prokb'),
        ),
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => false,
        'show_in_menu'        => false,
        'supports'            => array('title', 'custom-fields'),
        'show_in_rest'        => false,
    ));
    
    // Задачи
    register_post_type('prokb_task', array(
        'labels' => array(
            'name'               => __('Задачи', 'prokb'),
            'singular_name'      => __('Задача', 'prokb'),
        ),
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => false,
        'show_in_menu'        => false,
        'supports'            => array('title', 'author', 'custom-fields'),
        'show_in_rest'        => false,
    ));
    
    // Сообщения
    register_post_type('prokb_message', array(
        'labels' => array(
            'name'               => __('Сообщения', 'prokb'),
            'singular_name'      => __('Сообщение', 'prokb'),
        ),
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => false,
        'show_in_menu'        => false,
        'supports'            => array('title', 'content', 'author', 'custom-fields'),
        'show_in_rest'        => false,
    ));
    
    // Файлы
    register_post_type('prokb_file', array(
        'labels' => array(
            'name'               => __('Файлы', 'prokb'),
            'singular_name'      => __('Файл', 'prokb'),
        ),
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => false,
        'show_in_menu'        => false,
        'supports'            => array('title', 'custom-fields'),
        'show_in_rest'        => false,
    ));
    
    // Уведомления
    register_post_type('prokb_notification', array(
        'labels' => array(
            'name'               => __('Уведомления', 'prokb'),
            'singular_name'      => __('Уведомление', 'prokb'),
        ),
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => false,
        'show_in_menu'        => false,
        'supports'            => array('title', 'custom-fields'),
        'show_in_rest'        => false,
    ));
    
    // Контактные лица проектов
    register_post_type('prokb_contact', array(
        'labels' => array(
            'name'               => __('Контактные лица', 'prokb'),
            'singular_name'      => __('Контактное лицо', 'prokb'),
        ),
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => false,
        'show_in_menu'        => false,
        'supports'            => array('title', 'custom-fields'),
        'show_in_rest'        => false,
    ));
    
    // Блоки вводной информации
    register_post_type('prokb_intro_block', array(
        'labels' => array(
            'name'               => __('Блоки вводной информации', 'prokb'),
            'singular_name'      => __('Блок', 'prokb'),
        ),
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => false,
        'show_in_menu'        => false,
        'supports'            => array('title', 'content', 'custom-fields'),
        'show_in_rest'        => false,
    ));
    
    // Изыскания (стандартные)
    register_post_type('prokb_standard_investigation', array(
        'labels' => array(
            'name'               => __('Стандартные изыскания', 'prokb'),
            'singular_name'      => __('Изыскание', 'prokb'),
        ),
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => false,
        'show_in_menu'        => false,
        'supports'            => array('title', 'custom-fields'),
        'show_in_rest'        => false,
    ));
    
    // Изыскания проектов
    register_post_type('prokb_project_investigation', array(
        'labels' => array(
            'name'               => __('Изыскания проектов', 'prokb'),
            'singular_name'      => __('Изыскание проекта', 'prokb'),
        ),
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => false,
        'show_in_menu'        => false,
        'supports'            => array('title', 'custom-fields'),
        'show_in_rest'        => false,
    ));
    
    // Этапы экспертизы
    register_post_type('prokb_expertise_stage', array(
        'labels' => array(
            'name'               => __('Этапы экспертизы', 'prokb'),
            'singular_name'      => __('Этап экспертизы', 'prokb'),
        ),
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => false,
        'show_in_menu'        => false,
        'supports'            => array('title', 'custom-fields'),
        'show_in_rest'        => false,
    ));
    
    // Экспертиза проектов
    register_post_type('prokb_project_expertise', array(
        'labels' => array(
            'name'               => __('Экспертизы проектов', 'prokb'),
            'singular_name'      => __('Экспертиза проекта', 'prokb'),
        ),
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => false,
        'show_in_menu'        => false,
        'supports'            => array('title', 'custom-fields'),
        'show_in_rest'        => false,
    ));
    
    // Замечания экспертизы
    register_post_type('prokb_expertise_remark', array(
        'labels' => array(
            'name'               => __('Замечания экспертизы', 'prokb'),
            'singular_name'      => __('Замечание', 'prokb'),
        ),
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => false,
        'show_in_menu'        => false,
        'supports'            => array('title', 'content', 'custom-fields'),
        'show_in_rest'        => false,
    ));
    
    // Комментарии к сотрудникам
    register_post_type('prokb_employee_comment', array(
        'labels' => array(
            'name'               => __('Комментарии к сотрудникам', 'prokb'),
            'singular_name'      => __('Комментарий', 'prokb'),
        ),
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => false,
        'show_in_menu'        => false,
        'supports'            => array('title', 'content', 'author', 'custom-fields'),
        'show_in_rest'        => false,
    ));
    
    // Разделы проектирования (настраиваемые)
    register_post_type('prokb_design_section', array(
        'labels' => array(
            'name'               => __('Разделы проектирования', 'prokb'),
            'singular_name'      => __('Раздел', 'prokb'),
        ),
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => false,
        'show_in_menu'        => false,
        'supports'            => array('title', 'custom-fields'),
        'show_in_rest'        => false,
    ));
}
add_action('init', 'prokb_register_post_types');

/**
 * ============================================================================
 * МЕТА-ПОЛЯ ДЛЯ ПОЛЬЗОВАТЕЛЕЙ
 * ============================================================================
 */

function prokb_add_user_meta_fields() {
    register_meta('user', 'prokb_position', array(
        'type'         => 'string',
        'description'  => 'Должность сотрудника',
        'single'       => true,
        'show_in_rest' => false,
    ));
    
    register_meta('user', 'prokb_role', array(
        'type'         => 'string',
        'description'  => 'Роль в системе (director, gip, employee)',
        'single'       => true,
        'show_in_rest' => false,
    ));
    
    register_meta('user', 'prokb_competencies', array(
        'type'         => 'string',
        'description'  => 'Компетенции сотрудника (JSON массив)',
        'single'       => true,
        'show_in_rest' => false,
    ));
    
    register_meta('user', 'prokb_phone', array(
        'type'         => 'string',
        'description'  => 'Телефон сотрудника',
        'single'       => true,
        'show_in_rest' => false,
    ));
    
    register_meta('user', 'prokb_avatar_color', array(
        'type'         => 'string',
        'description'  => 'Цвет аватара',
        'single'       => true,
        'show_in_rest' => false,
    ));
    
    register_meta('user', 'prokb_is_archived', array(
        'type'         => 'boolean',
        'description'  => 'Сотрудник в архиве',
        'single'       => true,
        'show_in_rest' => false,
    ));
    
    register_meta('user', 'prokb_archive_reason', array(
        'type'         => 'string',
        'description'  => 'Причина архивации',
        'single'       => true,
        'show_in_rest' => false,
    ));
}
add_action('init', 'prokb_add_user_meta_fields');

/**
 * ============================================================================
 * ВСПОМОГАТЕЛЬНЫЕ ФУНКЦИИ
 * ============================================================================
 */

// Получить данные пользователя
function prokb_get_user_data($user_id) {
    $user = get_user_by('ID', $user_id);
    if (!$user) return null;
    
    $name = $user->display_name ?: $user->first_name ?: $user->user_login;
    $initials = '';
    $parts = explode(' ', $name);
    if (count($parts) >= 2) {
        $initials = mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1);
    } else {
        $initials = mb_substr($name, 0, 2);
    }
    $initials = mb_strtoupper($initials);
    
    $competencies = get_user_meta($user_id, 'prokb_competencies', true);
    $competencies_arr = $competencies ? json_decode($competencies, true) : array();
    
    return array(
        'id'             => $user->ID,
        'email'          => $user->user_email,
        'name'           => $name,
        'initials'       => $initials,
        'position'       => get_user_meta($user_id, 'prokb_position', true),
        'role'           => get_user_meta($user_id, 'prokb_role', true),
        'competencies'   => $competencies_arr,
        'phone'          => get_user_meta($user_id, 'prokb_phone', true),
        'avatar_color'   => get_user_meta($user_id, 'prokb_avatar_color', true),
        'is_archived'    => get_user_meta($user_id, 'prokb_is_archived', true),
        'archive_reason' => get_user_meta($user_id, 'prokb_archive_reason', true),
    );
}

// Форматирование проекта
function prokb_format_project($project, $detailed = false) {
    $id = $project->ID;
    
    $status = get_post_meta($id, 'status', true) ?: 'in_work';
    $gip_id = get_post_meta($id, 'gip_id', true);
    
    // Разделы
    $sections = get_posts(array(
        'post_type'      => 'prokb_section',
        'posts_per_page' => -1,
        'meta_key'       => 'project_id',
        'meta_value'     => $id,
        'orderby'        => 'ID',
        'order'          => 'ASC',
    ));
    
    $sections_data = array();
    $completed = 0;
    $in_progress = 0;
    
    foreach ($sections as $section) {
        $section_status = get_post_meta($section->ID, 'status', true) ?: 'not_started';
        $assignee_id = get_post_meta($section->ID, 'assignee_id', true);
        $expertise_status = get_post_meta($section->ID, 'expertise_status', true);
        
        if ($section_status === 'completed') $completed++;
        if ($section_status === 'in_progress') $in_progress++;
        
        $section_data = array(
            'id'              => $section->ID,
            'code'            => get_post_meta($section->ID, 'section_code', true) ?: $section->post_title,
            'description'     => get_post_meta($section->ID, 'description', true),
            'status'          => $section_status,
            'assignee_id'     => $assignee_id,
            'assignee'        => $assignee_id ? prokb_get_user_data($assignee_id) : null,
            'started_at'      => get_post_meta($section->ID, 'started_at', true),
            'completed_at'    => get_post_meta($section->ID, 'completed_at', true),
            'expertise_status'=> $expertise_status,
            'has_new_messages'=> false, // TODO: implement
        );
        
        $sections_data[] = $section_data;
    }
    
    $total_sections = count($sections_data);
    $progress = $total_sections > 0 ? round(($completed / $total_sections) * 100) : 0;
    
    $data = array(
        'id'                => $id,
        'name'              => $project->post_title,
        'address'           => get_post_meta($id, 'address', true),
        'type'              => get_post_meta($id, 'type', true) ?: 'construction',
        'deadline'          => get_post_meta($id, 'deadline', true),
        'customer_contact'  => get_post_meta($id, 'customer_contact', true),
        'customer_phone'    => get_post_meta($id, 'customer_phone', true),
        'expertise'         => get_post_meta($id, 'expertise', true) ?: 'none',
        'status'            => $status,
        'gip_id'            => $gip_id,
        'gip'               => $gip_id ? prokb_get_user_data($gip_id) : null,
        'code'              => get_post_meta($id, 'code', true),
        'description'       => get_post_meta($id, 'description', true),
        'created_at'        => get_the_date('d.m.Y', $id),
        'sections'          => $sections_data,
        'sections_total'    => $total_sections,
        'sections_completed'=> $completed,
        'sections_in_progress' => $in_progress,
        'progress'          => $progress,
        'archived_at'       => get_post_meta($id, 'archived_at', true),
        'archive_reason'    => get_post_meta($id, 'archive_reason', true),
        'positive_conclusion_file' => get_post_meta($id, 'positive_conclusion_file', true),
        'positive_conclusion_name' => get_post_meta($id, 'positive_conclusion_name', true),
    );
    
    // Детальная информация
    if ($detailed) {
        // Контактные лица
        $contacts = get_posts(array(
            'post_type'      => 'prokb_contact',
            'posts_per_page' => -1,
            'meta_key'       => 'project_id',
            'meta_value'     => $id,
        ));
        
        $data['contact_persons'] = array();
        foreach ($contacts as $contact) {
            $data['contact_persons'][] = array(
                'id'       => $contact->ID,
                'name'     => $contact->post_title,
                'position' => get_post_meta($contact->ID, 'position', true),
                'company'  => get_post_meta($contact->ID, 'company', true),
                'phone'    => get_post_meta($contact->ID, 'phone', true),
                'email'    => get_post_meta($contact->ID, 'email', true),
                'notes'    => get_post_meta($contact->ID, 'notes', true),
            );
        }
        
        // Блоки вводной информации
        $intro_blocks = get_posts(array(
            'post_type'      => 'prokb_intro_block',
            'posts_per_page' => -1,
            'meta_key'       => 'project_id',
            'meta_value'     => $id,
            'orderby'        => 'meta_value_num',
            'meta_key'       => 'order',
            'order'          => 'ASC',
        ));
        
        $data['intro_blocks'] = array();
        foreach ($intro_blocks as $block) {
            $data['intro_blocks'][] = array(
                'id'        => $block->ID,
                'type'      => get_post_meta($block->ID, 'type', true) ?: 'text',
                'title'     => $block->post_title,
                'content'   => $block->post_content,
                'file_name' => get_post_meta($block->ID, 'file_name', true),
                'file_path' => get_post_meta($block->ID, 'file_path', true),
                'order'     => get_post_meta($block->ID, 'order', true) ?: 0,
            );
        }
        
        // Изыскания
        $investigations = get_posts(array(
            'post_type'      => 'prokb_project_investigation',
            'posts_per_page' => -1,
            'meta_key'       => 'project_id',
            'meta_value'     => $id,
        ));
        
        $data['investigations'] = array();
        foreach ($investigations as $inv) {
            $standard_id = get_post_meta($inv->ID, 'standard_investigation_id', true);
            
            $data['investigations'][] = array(
                'id'                     => $inv->ID,
                'name'                   => $standard_id ? get_the_title($standard_id) : get_post_meta($inv->ID, 'custom_name', true),
                'standard_id'            => $standard_id,
                'is_custom'              => !$standard_id,
                'status'                 => get_post_meta($inv->ID, 'status', true) ?: 'not_started',
                'contractor_name'        => get_post_meta($inv->ID, 'contractor_name', true),
                'contractor_contact'     => get_post_meta($inv->ID, 'contractor_contact', true),
                'contractor_phone'       => get_post_meta($inv->ID, 'contractor_phone', true),
                'contractor_email'       => get_post_meta($inv->ID, 'contractor_email', true),
                'start_date'             => get_post_meta($inv->ID, 'start_date', true),
                'end_date'               => get_post_meta($inv->ID, 'end_date', true),
            );
        }
        
        // Экспертизы
        $expertises = get_posts(array(
            'post_type'      => 'prokb_project_expertise',
            'posts_per_page' => -1,
            'meta_key'       => 'project_id',
            'meta_value'     => $id,
        ));
        
        $data['expertises'] = array();
        foreach ($expertises as $exp) {
            $stage_id = get_post_meta($exp->ID, 'expertise_stage_id', true);
            
            // Замечания
            $remarks = get_posts(array(
                'post_type'      => 'prokb_expertise_remark',
                'posts_per_page' => -1,
                'meta_key'       => 'project_expertise_id',
                'meta_value'     => $exp->ID,
            ));
            
            $remarks_data = array();
            foreach ($remarks as $remark) {
                $section_id = get_post_meta($remark->ID, 'section_id', true);
                $remarks_data[] = array(
                    'id'          => $remark->ID,
                    'section_id'  => $section_id,
                    'section_code'=> $section_id ? get_post_meta($section_id, 'section_code', true) : '',
                    'content'     => $remark->post_content,
                    'file_name'   => get_post_meta($remark->ID, 'file_name', true),
                    'file_path'   => get_post_meta($remark->ID, 'file_path', true),
                    'is_resolved' => get_post_meta($remark->ID, 'is_resolved', true),
                    'resolved_at' => get_post_meta($remark->ID, 'resolved_at', true),
                );
            }
            
            $data['expertises'][] = array(
                'id'               => $exp->ID,
                'stage_id'         => $stage_id,
                'stage_name'       => $stage_id ? get_the_title($stage_id) : '',
                'expert_name'      => get_post_meta($exp->ID, 'expert_name', true),
                'expert_contact'   => get_post_meta($exp->ID, 'expert_contact', true),
                'expert_phone'     => get_post_meta($exp->ID, 'expert_phone', true),
                'expert_email'     => get_post_meta($exp->ID, 'expert_email', true),
                'start_date'       => get_post_meta($exp->ID, 'start_date', true),
                'end_date'         => get_post_meta($exp->ID, 'end_date', true),
                'remarks'          => $remarks_data,
            );
        }
    }
    
    return $data;
}

// Форматирование задачи
function prokb_format_task($task) {
    $assignee_id = get_post_meta($task->ID, 'assignee_id', true);
    $project_id = get_post_meta($task->ID, 'project_id', true);
    
    return array(
        'id'          => $task->ID,
        'title'       => $task->post_title,
        'description' => $task->post_content,
        'project_id'  => $project_id,
        'assignee_id' => $assignee_id,
        'assignee'    => $assignee_id ? prokb_get_user_data($assignee_id) : null,
        'author'      => prokb_get_user_data($task->post_author),
        'deadline'    => get_post_meta($task->ID, 'deadline', true),
        'priority'    => get_post_meta($task->ID, 'priority', true) ?: 'medium',
        'status'      => get_post_meta($task->ID, 'status', true) ?: 'not_started',
        'created_at'  => get_the_date('d.m.Y H:i', $task),
    );
}

// Форматирование сообщения
function prokb_format_message($message) {
    return array(
        'id'         => $message->ID,
        'content'    => $message->post_content,
        'author'     => prokb_get_user_data($message->post_author),
        'date'       => get_the_date('d.m.Y H:i', $message),
        'is_critical'=> get_post_meta($message->ID, 'is_critical', true),
        'is_resolved'=> get_post_meta($message->ID, 'is_resolved', true),
        'parent_id'  => get_post_meta($message->ID, 'parent_id', true),
    );
}

// Создать уведомление
function prokb_create_notification($user_id, $type, $message, $link_id = 0) {
    $notification_id = wp_insert_post(array(
        'post_type'    => 'prokb_notification',
        'post_title'   => $message,
        'post_status'  => 'publish',
    ));
    
    update_post_meta($notification_id, 'user_id', $user_id);
    update_post_meta($notification_id, 'type', $type);
    update_post_meta($notification_id, 'link', $link_id);
    update_post_meta($notification_id, 'is_read', false);
    
    return $notification_id;
}

// Описание раздела
function prokb_get_section_description($code) {
    $descriptions = array(
        'ГП'  => 'Генеральный план',
        'АР'  => 'Архитектурные решения',
        'КР'  => 'Конструктивные решения',
        'КЖ'  => 'Конструкции железобетонные',
        'ОВ'  => 'Отопление, вентиляция и кондиционирование',
        'ВК'  => 'Водоснабжение и канализация',
        'ЭОМ' => 'Электроснабжение и электрооборудование',
        'ЭС'  => 'Электроснабжение',
        'ТС'  => 'Теплоснабжение',
        'ГСВ' => 'Газоснабжение (внутреннее)',
        'ГСН' => 'Газоснабжение (наружное)',
        'СС'  => 'Слаботочные системы',
        'ПОС' => 'Проект организации строительства',
        'ПОД' => 'Проект организации дорожного движения',
        'ОДИ' => 'Охрана дорожного движения',
    );
    
    return isset($descriptions[$code]) ? $descriptions[$code] : $code;
}

/**
 * ============================================================================
 * AJAX ОБРАБОТЧИКИ - АВТОРИЗАЦИЯ
 * ============================================================================
 */

function prokb_ajax_login() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    $email = sanitize_email($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        wp_send_json_error(array('message' => 'Введите email и пароль'));
    }
    
    $user = get_user_by('email', $email);
    
    if (!$user) {
        wp_send_json_error(array('message' => 'Пользователь не найден'));
    }
    
    $prokb_role = get_user_meta($user->ID, 'prokb_role', true);
    if (!$prokb_role) {
        wp_send_json_error(array('message' => 'У пользователя нет доступа к системе'));
    }
    
    // Проверяем архивацию
    if (get_user_meta($user->ID, 'prokb_is_archived', true)) {
        wp_send_json_error(array('message' => 'Пользователь архивирован'));
    }
    
    // Для демо-режима: пароль от 4 символов
    if (strlen($password) >= 4) {
        wp_set_current_user($user->ID);
        wp_set_auth_cookie($user->ID, true);
        
        wp_send_json_success(array(
            'message' => 'Успешный вход',
            'user'    => prokb_get_user_data($user->ID),
        ));
    }
    
    wp_send_json_error(array('message' => 'Неверный пароль'));
}
add_action('wp_ajax_prokb_login', 'prokb_ajax_login');
add_action('wp_ajax_nopriv_prokb_login', 'prokb_ajax_login');

function prokb_ajax_logout() {
    check_ajax_referer('prokb_nonce', 'nonce');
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
    
    if (!$prokb_role) {
        wp_send_json_success(array('authenticated' => false));
    }
    
    wp_send_json_success(array(
        'authenticated' => true,
        'user'          => prokb_get_user_data($user_id),
    ));
}
add_action('wp_ajax_prokb_check_auth', 'prokb_ajax_check_auth');
add_action('wp_ajax_nopriv_prokb_check_auth', 'prokb_ajax_check_auth');

/**
 * ============================================================================
 * AJAX ОБРАБОТЧИКИ - ПРОЕКТЫ
 * ============================================================================
 */

function prokb_ajax_get_projects() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    $status_filter = sanitize_text_field($_POST['status'] ?? '');
    
    $args = array(
        'post_type'      => 'prokb_project',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    );
    
    // Фильтр по статусу
    if ($status_filter) {
        $args['meta_query'] = array(
            array(
                'key'   => 'status',
                'value' => $status_filter,
            ),
        );
    }
    
    // Сотрудники видят только проекты, где они назначены на разделы
    if ($prokb_role === 'employee') {
        $projects = get_posts($args);
        $filtered = array();
        
        foreach ($projects as $project) {
            $sections = get_posts(array(
                'post_type'      => 'prokb_section',
                'posts_per_page' => -1,
                'meta_key'       => 'project_id',
                'meta_value'     => $project->ID,
            ));
            
            $assigned = false;
            foreach ($sections as $section) {
                $assignee = get_post_meta($section->ID, 'assignee_id', true);
                if ($assignee == $user_id) {
                    $assigned = true;
                    break;
                }
            }
            
            if ($assigned) {
                $filtered[] = $project;
            }
        }
        
        $projects = $filtered;
    } else {
        $projects = get_posts($args);
    }
    
    $result = array();
    foreach ($projects as $project) {
        $result[] = prokb_format_project($project);
    }
    
    wp_send_json_success($result);
}
add_action('wp_ajax_prokb_get_projects', 'prokb_ajax_get_projects');

function prokb_ajax_get_project() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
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

function prokb_ajax_create_project() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав для создания проекта'));
    }
    
    $name = sanitize_text_field($_POST['name'] ?? '');
    $code = sanitize_text_field($_POST['code'] ?? '');
    $address = sanitize_text_field($_POST['address'] ?? '');
    $type = sanitize_text_field($_POST['type'] ?? 'construction');
    $deadline = sanitize_text_field($_POST['deadline'] ?? '');
    $expertise = sanitize_text_field($_POST['expertise'] ?? 'none');
    $gip_id = intval($_POST['gip_id'] ?? 0);
    $description = sanitize_textarea_field($_POST['description'] ?? '');
    $sections = isset($_POST['sections']) ? json_decode(stripslashes($_POST['sections']), true) : array();
    
    if (empty($name)) {
        wp_send_json_error(array('message' => 'Название проекта обязательно'));
    }
    
    $project_id = wp_insert_post(array(
        'post_type'    => 'prokb_project',
        'post_title'   => $name,
        'post_status'  => 'publish',
        'post_author'  => $user_id,
    ));
    
    if (is_wp_error($project_id)) {
        wp_send_json_error(array('message' => 'Ошибка создания проекта'));
    }
    
    // Мета-поля проекта
    update_post_meta($project_id, 'code', $code);
    update_post_meta($project_id, 'address', $address);
    update_post_meta($project_id, 'type', $type);
    update_post_meta($project_id, 'deadline', $deadline);
    update_post_meta($project_id, 'expertise', $expertise);
    update_post_meta($project_id, 'description', $description);
    update_post_meta($project_id, 'status', 'in_work');
    if ($gip_id) {
        update_post_meta($project_id, 'gip_id', $gip_id);
    }
    
    // Создаём разделы
    if (!empty($sections)) {
        foreach ($sections as $section_code) {
            $section_id = wp_insert_post(array(
                'post_type'    => 'prokb_section',
                'post_title'   => $section_code,
                'post_status'  => 'publish',
            ));
            
            update_post_meta($section_id, 'project_id', $project_id);
            update_post_meta($section_id, 'section_code', $section_code);
            update_post_meta($section_id, 'status', 'not_started');
            update_post_meta($section_id, 'description', prokb_get_section_description($section_code));
        }
    }
    
    wp_send_json_success(array(
        'message'    => 'Проект создан',
        'project_id' => $project_id,
    ));
}
add_action('wp_ajax_prokb_create_project', 'prokb_ajax_create_project');

function prokb_ajax_update_project() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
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
    
    // Обновляем название
    if (isset($_POST['name'])) {
        wp_update_post(array(
            'ID'         => $project_id,
            'post_title' => sanitize_text_field($_POST['name']),
        ));
    }
    
    // Обновляем поля
    $fields = array('code', 'address', 'type', 'deadline', 'expertise', 'description', 'status', 'gip_id');
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($project_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
    
    // Обновляем разделы
    if (isset($_POST['sections'])) {
        $new_sections = json_decode(stripslashes($_POST['sections']), true);
        
        // Получаем текущие разделы
        $current_sections = get_posts(array(
            'post_type'      => 'prokb_section',
            'posts_per_page' => -1,
            'meta_key'       => 'project_id',
            'meta_value'     => $project_id,
        ));
        
        $current_codes = array();
        foreach ($current_sections as $section) {
            $code = get_post_meta($section->ID, 'section_code', true);
            $current_codes[$code] = $section->ID;
        }
        
        // Добавляем новые разделы
        foreach ($new_sections as $code) {
            if (!isset($current_codes[$code])) {
                $section_id = wp_insert_post(array(
                    'post_type'    => 'prokb_section',
                    'post_title'   => $code,
                    'post_status'  => 'publish',
                ));
                
                update_post_meta($section_id, 'project_id', $project_id);
                update_post_meta($section_id, 'section_code', $code);
                update_post_meta($section_id, 'status', 'not_started');
                update_post_meta($section_id, 'description', prokb_get_section_description($code));
            }
        }
    }
    
    wp_send_json_success(array('message' => 'Проект обновлён'));
}
add_action('wp_ajax_prokb_update_project', 'prokb_ajax_update_project');

function prokb_ajax_archive_project() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав для архивации проекта'));
    }
    
    $project_id = intval($_POST['project_id'] ?? 0);
    $reason = sanitize_text_field($_POST['reason'] ?? '');
    
    if (!$project_id) {
        wp_send_json_error(array('message' => 'ID проекта не указан'));
    }
    
    update_post_meta($project_id, 'status', 'archived');
    update_post_meta($project_id, 'archived_at', current_time('mysql'));
    update_post_meta($project_id, 'archive_reason', $reason);
    
    wp_send_json_success(array('message' => 'Проект перемещён в архив'));
}
add_action('wp_ajax_prokb_archive_project', 'prokb_ajax_archive_project');

function prokb_ajax_restore_project() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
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
    
    update_post_meta($project_id, 'status', 'in_work');
    delete_post_meta($project_id, 'archived_at');
    delete_post_meta($project_id, 'archive_reason');
    
    wp_send_json_success(array('message' => 'Проект восстановлен из архива'));
}
add_action('wp_ajax_prokb_restore_project', 'prokb_ajax_restore_project');

function prokb_ajax_delete_project() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if ($prokb_role !== 'director') {
        wp_send_json_error(array('message' => 'Нет прав для удаления проекта'));
    }
    
    $project_id = intval($_POST['project_id'] ?? 0);
    
    if (!$project_id) {
        wp_send_json_error(array('message' => 'ID проекта не указан'));
    }
    
    // Удаляем все связанные данные
    $types = array('prokb_section', 'prokb_contact', 'prokb_intro_block', 'prokb_project_investigation', 'prokb_project_expertise');
    
    foreach ($types as $type) {
        $posts = get_posts(array(
            'post_type'      => $type,
            'posts_per_page' => -1,
            'meta_key'       => 'project_id',
            'meta_value'     => $project_id,
        ));
        
        foreach ($posts as $post) {
            wp_delete_post($post->ID, true);
        }
    }
    
    // Удаляем замечания экспертизы
    $expertises = get_posts(array(
        'post_type'      => 'prokb_project_expertise',
        'posts_per_page' => -1,
        'meta_key'       => 'project_id',
        'meta_value'     => $project_id,
    ));
    
    foreach ($expertises as $exp) {
        $remarks = get_posts(array(
            'post_type'      => 'prokb_expertise_remark',
            'posts_per_page' => -1,
            'meta_key'       => 'project_expertise_id',
            'meta_value'     => $exp->ID,
        ));
        
        foreach ($remarks as $remark) {
            wp_delete_post($remark->ID, true);
        }
    }
    
    // Удаляем проект
    wp_delete_post($project_id, true);
    
    wp_send_json_success(array('message' => 'Проект удалён'));
}
add_action('wp_ajax_prokb_delete_project', 'prokb_ajax_delete_project');

/**
 * ============================================================================
 * AJAX ОБРАБОТЧИКИ - КОНТАКТНЫЕ ЛИЦА
 * ============================================================================
 */

function prokb_ajax_add_contact() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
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
    $position = sanitize_text_field($_POST['position'] ?? '');
    $company = sanitize_text_field($_POST['company'] ?? '');
    $phone = sanitize_text_field($_POST['phone'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $notes = sanitize_textarea_field($_POST['notes'] ?? '');
    
    if (!$project_id || empty($name)) {
        wp_send_json_error(array('message' => 'Недостаточно данных'));
    }
    
    $contact_id = wp_insert_post(array(
        'post_type'    => 'prokb_contact',
        'post_title'   => $name,
        'post_status'  => 'publish',
    ));
    
    update_post_meta($contact_id, 'project_id', $project_id);
    update_post_meta($contact_id, 'position', $position);
    update_post_meta($contact_id, 'company', $company);
    update_post_meta($contact_id, 'phone', $phone);
    update_post_meta($contact_id, 'email', $email);
    update_post_meta($contact_id, 'notes', $notes);
    
    wp_send_json_success(array(
        'message'   => 'Контакт добавлен',
        'contact'   => array(
            'id'       => $contact_id,
            'name'     => $name,
            'position' => $position,
            'company'  => $company,
            'phone'    => $phone,
            'email'    => $email,
            'notes'    => $notes,
        ),
    ));
}
add_action('wp_ajax_prokb_add_contact', 'prokb_ajax_add_contact');

function prokb_ajax_delete_contact() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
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
 * AJAX ОБРАБОТЧИКИ - ВВОДНАЯ ИНФОРМАЦИЯ
 * ============================================================================
 */

function prokb_ajax_add_intro_block() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $project_id = intval($_POST['project_id'] ?? 0);
    $type = sanitize_text_field($_POST['type'] ?? 'text');
    $title = sanitize_text_field($_POST['title'] ?? '');
    $content = sanitize_textarea_field($_POST['content'] ?? '');
    $order = intval($_POST['order'] ?? 0);
    
    if (!$project_id || empty($title)) {
        wp_send_json_error(array('message' => 'Недостаточно данных'));
    }
    
    $block_id = wp_insert_post(array(
        'post_type'    => 'prokb_intro_block',
        'post_title'   => $title,
        'post_content' => $content,
        'post_status'  => 'publish',
    ));
    
    update_post_meta($block_id, 'project_id', $project_id);
    update_post_meta($block_id, 'type', $type);
    update_post_meta($block_id, 'order', $order);
    
    // Загрузка файла
    if ($type === 'file' && isset($_FILES['file'])) {
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        
        $upload = wp_handle_upload($_FILES['file'], array('test_form' => false));
        
        if (!isset($upload['error'])) {
            update_post_meta($block_id, 'file_name', $_FILES['file']['name']);
            update_post_meta($block_id, 'file_path', $upload['url']);
        }
    }
    
    wp_send_json_success(array(
        'message' => 'Блок добавлен',
        'block'   => array(
            'id'        => $block_id,
            'type'      => $type,
            'title'     => $title,
            'content'   => $content,
            'file_name' => get_post_meta($block_id, 'file_name', true),
            'file_path' => get_post_meta($block_id, 'file_path', true),
            'order'     => $order,
        ),
    ));
}
add_action('wp_ajax_prokb_add_intro_block', 'prokb_ajax_add_intro_block');

function prokb_ajax_delete_intro_block() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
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
 * AJAX ОБРАБОТЧИКИ - РАЗДЕЛЫ
 * ============================================================================
 */

function prokb_ajax_update_section_status() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $section_id = intval($_POST['section_id'] ?? 0);
    $status = sanitize_text_field($_POST['status'] ?? '');
    
    if (!$section_id || !$status) {
        wp_send_json_error(array('message' => 'Недостаточно данных'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    $assignee_id = get_post_meta($section_id, 'assignee_id', true);
    
    if (!in_array($prokb_role, array('director', 'gip')) && $assignee_id != $user_id) {
        wp_send_json_error(array('message' => 'Нет прав для изменения статуса'));
    }
    
    update_post_meta($section_id, 'status', $status);
    
    if ($status === 'in_progress' && !get_post_meta($section_id, 'started_at', true)) {
        update_post_meta($section_id, 'started_at', current_time('mysql'));
    }
    
    if ($status === 'completed') {
        update_post_meta($section_id, 'completed_at', current_time('mysql'));
    }
    
    wp_send_json_success(array('message' => 'Статус обновлён'));
}
add_action('wp_ajax_prokb_update_section_status', 'prokb_ajax_update_section_status');

function prokb_ajax_assign_section() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав для назначения'));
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

function prokb_ajax_update_section_expertise_status() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $section_id = intval($_POST['section_id'] ?? 0);
    $expertise_status = sanitize_text_field($_POST['expertise_status'] ?? '');
    
    if (!$section_id || !$expertise_status) {
        wp_send_json_error(array('message' => 'Недостаточно данных'));
    }
    
    update_post_meta($section_id, 'expertise_status', $expertise_status);
    
    wp_send_json_success(array('message' => 'Статус экспертизы обновлён'));
}
add_action('wp_ajax_prokb_update_section_expertise_status', 'prokb_ajax_update_section_expertise_status');

/**
 * ============================================================================
 * AJAX ОБРАБОТЧИКИ - ИЗЫСКАНИЯ
 * ============================================================================
 */

function prokb_ajax_get_standard_investigations() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $investigations = get_posts(array(
        'post_type'      => 'prokb_standard_investigation',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'title',
        'order'          => 'ASC',
    ));
    
    $result = array();
    foreach ($investigations as $inv) {
        $result[] = array(
            'id'          => $inv->ID,
            'name'        => $inv->post_title,
            'code'        => get_post_meta($inv->ID, 'code', true),
            'description' => get_post_meta($inv->ID, 'description', true),
        );
    }
    
    // Если пусто, создаём стандартные изыскания
    if (empty($result)) {
        $standard = array(
            'ГИ' => 'Геодезические изыскания',
            'ГИ' => 'Геологические изыскания',
            'ЭИ' => 'Экологические изыскания',
            'ГИ' => 'Гидрометеорологические изыскания',
            'АИ' => 'Археологические изыскания',
        );
        
        foreach ($standard as $code => $name) {
            $id = wp_insert_post(array(
                'post_type'    => 'prokb_standard_investigation',
                'post_title'   => $name,
                'post_status'  => 'publish',
            ));
            
            update_post_meta($id, 'code', $code);
            $result[] = array('id' => $id, 'name' => $name, 'code' => $code);
        }
    }
    
    wp_send_json_success($result);
}
add_action('wp_ajax_prokb_get_standard_investigations', 'prokb_ajax_get_standard_investigations');

function prokb_ajax_add_project_investigation() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $project_id = intval($_POST['project_id'] ?? 0);
    $standard_id = intval($_POST['standard_id'] ?? 0);
    $custom_name = sanitize_text_field($_POST['custom_name'] ?? '');
    
    if (!$project_id || (!$standard_id && empty($custom_name))) {
        wp_send_json_error(array('message' => 'Недостаточно данных'));
    }
    
    $name = $standard_id ? get_the_title($standard_id) : $custom_name;
    
    $inv_id = wp_insert_post(array(
        'post_type'    => 'prokb_project_investigation',
        'post_title'   => $name,
        'post_status'  => 'publish',
    ));
    
    update_post_meta($inv_id, 'project_id', $project_id);
    if ($standard_id) {
        update_post_meta($inv_id, 'standard_investigation_id', $standard_id);
    } else {
        update_post_meta($inv_id, 'custom_name', $custom_name);
    }
    update_post_meta($inv_id, 'status', 'not_started');
    
    wp_send_json_success(array(
        'message' => 'Изыскание добавлено',
        'investigation' => array(
            'id'        => $inv_id,
            'name'      => $name,
            'standard_id'=> $standard_id,
            'is_custom' => !$standard_id,
            'status'    => 'not_started',
        ),
    ));
}
add_action('wp_ajax_prokb_add_project_investigation', 'prokb_ajax_add_project_investigation');

function prokb_ajax_update_project_investigation() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $inv_id = intval($_POST['investigation_id'] ?? 0);
    
    if (!$inv_id) {
        wp_send_json_error(array('message' => 'ID изыскания не указан'));
    }
    
    $fields = array('status', 'contractor_name', 'contractor_contact', 'contractor_phone', 'contractor_email', 'start_date', 'end_date');
    
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($inv_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
    
    wp_send_json_success(array('message' => 'Изыскание обновлено'));
}
add_action('wp_ajax_prokb_update_project_investigation', 'prokb_ajax_update_project_investigation');

function prokb_ajax_delete_project_investigation() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $inv_id = intval($_POST['investigation_id'] ?? 0);
    
    if (!$inv_id) {
        wp_send_json_error(array('message' => 'ID изыскания не указан'));
    }
    
    wp_delete_post($inv_id, true);
    
    wp_send_json_success(array('message' => 'Изыскание удалено'));
}
add_action('wp_ajax_prokb_delete_project_investigation', 'prokb_ajax_delete_project_investigation');

/**
 * ============================================================================
 * AJAX ОБРАБОТЧИКИ - ЭКСПЕРТИЗА
 * ============================================================================
 */

function prokb_ajax_get_expertise_stages() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $stages = get_posts(array(
        'post_type'      => 'prokb_expertise_stage',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'meta_value_num',
        'meta_key'       => 'order',
        'order'          => 'ASC',
    ));
    
    $result = array();
    foreach ($stages as $stage) {
        $result[] = array(
            'id'          => $stage->ID,
            'name'        => $stage->post_title,
            'code'        => get_post_meta($stage->ID, 'code', true),
            'description' => get_post_meta($stage->ID, 'description', true),
            'order'       => get_post_meta($stage->ID, 'order', true) ?: 0,
        );
    }
    
    // Если пусто, создаём стандартные этапы
    if (empty($result)) {
        $standard_stages = array(
            'izisk'      => 'Экспертиза изысканий',
            'proekt_doc' => 'Экспертиза проектной документации',
            'rab_doc'    => 'Экспертиза рабочей документации',
            'cost'       => 'Экспертиза стоимости',
        );
        
        $order = 0;
        foreach ($standard_stages as $code => $name) {
            $id = wp_insert_post(array(
                'post_type'    => 'prokb_expertise_stage',
                'post_title'   => $name,
                'post_status'  => 'publish',
            ));
            
            update_post_meta($id, 'code', $code);
            update_post_meta($id, 'order', $order++);
            $result[] = array('id' => $id, 'name' => $name, 'code' => $code, 'order' => $order - 1);
        }
    }
    
    wp_send_json_success($result);
}
add_action('wp_ajax_prokb_get_expertise_stages', 'prokb_ajax_get_expertise_stages');

function prokb_ajax_add_project_expertise() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $project_id = intval($_POST['project_id'] ?? 0);
    $stage_id = intval($_POST['stage_id'] ?? 0);
    
    if (!$project_id || !$stage_id) {
        wp_send_json_error(array('message' => 'Недостаточно данных'));
    }
    
    // Проверяем, не существует ли уже такой этап
    $existing = get_posts(array(
        'post_type'      => 'prokb_project_expertise',
        'posts_per_page' => 1,
        'meta_query'     => array(
            'relation' => 'AND',
            array('key' => 'project_id', 'value' => $project_id),
            array('key' => 'expertise_stage_id', 'value' => $stage_id),
        ),
    ));
    
    if (!empty($existing)) {
        wp_send_json_error(array('message' => 'Этот этап экспертизы уже добавлен'));
    }
    
    $exp_id = wp_insert_post(array(
        'post_type'    => 'prokb_project_expertise',
        'post_title'   => get_the_title($stage_id),
        'post_status'  => 'publish',
    ));
    
    update_post_meta($exp_id, 'project_id', $project_id);
    update_post_meta($exp_id, 'expertise_stage_id', $stage_id);
    
    wp_send_json_success(array(
        'message'   => 'Этап экспертизы добавлен',
        'expertise' => array(
            'id'         => $exp_id,
            'stage_id'   => $stage_id,
            'stage_name' => get_the_title($stage_id),
        ),
    ));
}
add_action('wp_ajax_prokb_add_project_expertise', 'prokb_ajax_add_project_expertise');

function prokb_ajax_update_project_expertise() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $exp_id = intval($_POST['expertise_id'] ?? 0);
    
    if (!$exp_id) {
        wp_send_json_error(array('message' => 'ID экспертизы не указан'));
    }
    
    $fields = array('expert_name', 'expert_contact', 'expert_phone', 'expert_email', 'start_date', 'end_date');
    
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($exp_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
    
    wp_send_json_success(array('message' => 'Экспертиза обновлена'));
}
add_action('wp_ajax_prokb_update_project_expertise', 'prokb_ajax_update_project_expertise');

function prokb_ajax_delete_project_expertise() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $exp_id = intval($_POST['expertise_id'] ?? 0);
    
    if (!$exp_id) {
        wp_send_json_error(array('message' => 'ID экспертизы не указан'));
    }
    
    // Удаляем замечания
    $remarks = get_posts(array(
        'post_type'      => 'prokb_expertise_remark',
        'posts_per_page' => -1,
        'meta_key'       => 'project_expertise_id',
        'meta_value'     => $exp_id,
    ));
    
    foreach ($remarks as $remark) {
        wp_delete_post($remark->ID, true);
    }
    
    wp_delete_post($exp_id, true);
    
    wp_send_json_success(array('message' => 'Экспертиза удалена'));
}
add_action('wp_ajax_prokb_delete_project_expertise', 'prokb_ajax_delete_project_expertise');

function prokb_ajax_add_expertise_remark() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $exp_id = intval($_POST['expertise_id'] ?? 0);
    $section_id = intval($_POST['section_id'] ?? 0);
    $content = sanitize_textarea_field($_POST['content'] ?? '');
    
    if (!$exp_id) {
        wp_send_json_error(array('message' => 'ID экспертизы не указан'));
    }
    
    $remark_id = wp_insert_post(array(
        'post_type'    => 'prokb_expertise_remark',
        'post_title'   => 'Замечание от ' . date('d.m.Y'),
        'post_content' => $content,
        'post_status'  => 'publish',
    ));
    
    update_post_meta($remark_id, 'project_expertise_id', $exp_id);
    update_post_meta($remark_id, 'section_id', $section_id);
    update_post_meta($remark_id, 'is_resolved', false);
    
    // Загрузка файла
    if (isset($_FILES['file'])) {
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        
        $upload = wp_handle_upload($_FILES['file'], array('test_form' => false));
        
        if (!isset($upload['error'])) {
            update_post_meta($remark_id, 'file_name', $_FILES['file']['name']);
            update_post_meta($remark_id, 'file_path', $upload['url']);
        }
    }
    
    wp_send_json_success(array(
        'message' => 'Замечание добавлено',
        'remark'  => array(
            'id'          => $remark_id,
            'section_id'  => $section_id,
            'content'     => $content,
            'file_name'   => get_post_meta($remark_id, 'file_name', true),
            'file_path'   => get_post_meta($remark_id, 'file_path', true),
            'is_resolved' => false,
        ),
    ));
}
add_action('wp_ajax_prokb_add_expertise_remark', 'prokb_ajax_add_expertise_remark');

function prokb_ajax_resolve_expertise_remark() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $remark_id = intval($_POST['remark_id'] ?? 0);
    $resolved = $_POST['resolved'] === 'true';
    
    if (!$remark_id) {
        wp_send_json_error(array('message' => 'ID замечания не указан'));
    }
    
    update_post_meta($remark_id, 'is_resolved', $resolved);
    
    if ($resolved) {
        update_post_meta($remark_id, 'resolved_at', current_time('mysql'));
    } else {
        delete_post_meta($remark_id, 'resolved_at');
    }
    
    wp_send_json_success(array('message' => $resolved ? 'Замечание отмечено как решённое' : 'Замечание восстановлено'));
}
add_action('wp_ajax_prokb_resolve_expertise_remark', 'prokb_ajax_resolve_expertise_remark');

function prokb_ajax_upload_positive_conclusion() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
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
    
    if (!isset($_FILES['file'])) {
        wp_send_json_error(array('message' => 'Файл не загружен'));
    }
    
    require_once(ABSPATH . 'wp-admin/includes/file.php');
    
    $upload = wp_handle_upload($_FILES['file'], array('test_form' => false));
    
    if (isset($upload['error'])) {
        wp_send_json_error(array('message' => $upload['error']));
    }
    
    update_post_meta($project_id, 'positive_conclusion_file', $upload['url']);
    update_post_meta($project_id, 'positive_conclusion_name', $_FILES['file']['name']);
    
    wp_send_json_success(array(
        'message'  => 'Файл загружен',
        'file_url' => $upload['url'],
        'file_name'=> $_FILES['file']['name'],
    ));
}
add_action('wp_ajax_prokb_upload_positive_conclusion', 'prokb_ajax_upload_positive_conclusion');

/**
 * ============================================================================
 * AJAX ОБРАБОТЧИКИ - РАЗДЕЛЫ ПРОЕКТИРОВАНИЯ (НАСТРАИВАЕМЫЕ)
 * ============================================================================
 */

function prokb_ajax_get_design_sections() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $sections = get_posts(array(
        'post_type'      => 'prokb_design_section',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'meta_value_num',
        'meta_key'       => 'order',
        'order'          => 'ASC',
    ));
    
    $result = array();
    foreach ($sections as $section) {
        $result[] = array(
            'id'          => $section->ID,
            'name'        => $section->post_title,
            'code'        => get_post_meta($section->ID, 'code', true),
            'description' => get_post_meta($section->ID, 'description', true),
            'order'       => get_post_meta($section->ID, 'order', true) ?: 0,
            'is_active'   => get_post_meta($section->ID, 'is_active', true) !== '0',
        );
    }
    
    // Если пусто, создаём стандартные разделы
    if (empty($result)) {
        $standard_sections = array(
            'ГП'  => 'Генеральный план',
            'АР'  => 'Архитектурные решения',
            'КР'  => 'Конструктивные решения',
            'КЖ'  => 'Конструкции железобетонные',
            'КМ'  => 'Конструкции металлические',
            'ОВ'  => 'Отопление, вентиляция и кондиционирование',
            'ВК'  => 'Водоснабжение и канализация',
            'ЭОМ' => 'Электроснабжение и электрооборудование',
            'ЭС'  => 'Электроснабжение',
            'ТС'  => 'Теплоснабжение',
            'ГСВ' => 'Газоснабжение внутреннее',
            'СС'  => 'Слаботочные системы',
            'ПОС' => 'Проект организации строительства',
        );
        
        $order = 0;
        foreach ($standard_sections as $code => $name) {
            $id = wp_insert_post(array(
                'post_type'    => 'prokb_design_section',
                'post_title'   => $name,
                'post_status'  => 'publish',
            ));
            
            update_post_meta($id, 'code', $code);
            update_post_meta($id, 'order', $order++);
            update_post_meta($id, 'is_active', '1');
            $result[] = array('id' => $id, 'name' => $name, 'code' => $code, 'order' => $order - 1, 'is_active' => true);
        }
    }
    
    wp_send_json_success($result);
}
add_action('wp_ajax_prokb_get_design_sections', 'prokb_ajax_get_design_sections');

function prokb_ajax_save_design_section() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if ($prokb_role !== 'director') {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $section_id = intval($_POST['section_id'] ?? 0);
    $code = sanitize_text_field($_POST['code'] ?? '');
    $name = sanitize_text_field($_POST['name'] ?? '');
    $description = sanitize_text_field($_POST['description'] ?? '');
    $order = intval($_POST['order'] ?? 0);
    $is_active = $_POST['is_active'] === 'true';
    
    if (empty($code) || empty($name)) {
        wp_send_json_error(array('message' => 'Код и название обязательны'));
    }
    
    if ($section_id) {
        // Обновление
        wp_update_post(array(
            'ID'         => $section_id,
            'post_title' => $name,
        ));
    } else {
        // Создание
        $section_id = wp_insert_post(array(
            'post_type'    => 'prokb_design_section',
            'post_title'   => $name,
            'post_status'  => 'publish',
        ));
    }
    
    update_post_meta($section_id, 'code', $code);
    update_post_meta($section_id, 'description', $description);
    update_post_meta($section_id, 'order', $order);
    update_post_meta($section_id, 'is_active', $is_active ? '1' : '0');
    
    wp_send_json_success(array(
        'message' => 'Раздел сохранён',
        'section' => array(
            'id'          => $section_id,
            'code'        => $code,
            'name'        => $name,
            'description' => $description,
            'order'       => $order,
            'is_active'   => $is_active,
        ),
    ));
}
add_action('wp_ajax_prokb_save_design_section', 'prokb_ajax_save_design_section');

function prokb_ajax_delete_design_section() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if ($prokb_role !== 'director') {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $section_id = intval($_POST['section_id'] ?? 0);
    
    if (!$section_id) {
        wp_send_json_error(array('message' => 'ID раздела не указан'));
    }
    
    wp_delete_post($section_id, true);
    
    wp_send_json_success(array('message' => 'Раздел удалён'));
}
add_action('wp_ajax_prokb_delete_design_section', 'prokb_ajax_delete_design_section');

/**
 * ============================================================================
 * AJAX ОБРАБОТЧИКИ - СОТРУДНИКИ
 * ============================================================================
 */

function prokb_ajax_get_employees() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    $show_archived = $_POST['show_archived'] === 'true';
    
    $args = array(
        'meta_key' => 'prokb_role',
    );
    
    if (!$show_archived) {
        $args['meta_query'] = array(
            'relation' => 'OR',
            array(
                'key'     => 'prokb_is_archived',
                'compare' => 'NOT EXISTS',
            ),
            array(
                'key'     => 'prokb_is_archived',
                'value'   => '1',
                'compare' => '!=',
            ),
        );
    }
    
    $users = get_users($args);
    
    $result = array();
    foreach ($users as $user) {
        $data = prokb_get_user_data($user->ID);
        if ($data) $result[] = $data;
    }
    
    wp_send_json_success($result);
}
add_action('wp_ajax_prokb_get_employees', 'prokb_ajax_get_employees');

function prokb_ajax_get_employee_profile() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $employee_id = intval($_POST['employee_id'] ?? 0);
    
    if (!$employee_id) {
        wp_send_json_error(array('message' => 'ID сотрудника не указан'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    $employee = prokb_get_user_data($employee_id);
    if (!$employee) {
        wp_send_json_error(array('message' => 'Сотрудник не найден'));
    }
    
    // Получаем разделы, в которых участвует сотрудник
    $sections = get_posts(array(
        'post_type'      => 'prokb_section',
        'posts_per_page' => -1,
        'meta_key'       => 'assignee_id',
        'meta_value'     => $employee_id,
    ));
    
    $projects_data = array();
    $sections_data = array();
    
    foreach ($sections as $section) {
        $project_id = get_post_meta($section->ID, 'project_id', true);
        $project = get_post($project_id);
        
        if ($project) {
            if (!isset($projects_data[$project_id])) {
                $projects_data[$project_id] = array(
                    'id'      => $project_id,
                    'name'    => $project->post_title,
                    'status'  => get_post_meta($project_id, 'status', true),
                    'sections'=> array(),
                );
            }
            
            $projects_data[$project_id]['sections'][] = array(
                'id'       => $section->ID,
                'code'     => get_post_meta($section->ID, 'section_code', true),
                'status'   => get_post_meta($section->ID, 'status', true),
                'started_at' => get_post_meta($section->ID, 'started_at', true),
                'completed_at' => get_post_meta($section->ID, 'completed_at', true),
            );
        }
    }
    
    // Комментарии к сотруднику (только для директора и ГИПа)
    $comments = array();
    if (in_array($prokb_role, array('director', 'gip'))) {
        $comments_posts = get_posts(array(
            'post_type'      => 'prokb_employee_comment',
            'posts_per_page' => -1,
            'meta_key'       => 'employee_id',
            'meta_value'     => $employee_id,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ));
        
        foreach ($comments_posts as $comment) {
            $comments[] = array(
                'id'        => $comment->ID,
                'content'   => $comment->post_content,
                'author'    => prokb_get_user_data($comment->post_author),
                'date'      => get_the_date('d.m.Y H:i', $comment),
                'is_private'=> get_post_meta($comment->ID, 'is_private', true),
            );
        }
    }
    
    wp_send_json_success(array(
        'employee'  => $employee,
        'projects'  => array_values($projects_data),
        'comments'  => $comments,
    ));
}
add_action('wp_ajax_prokb_get_employee_profile', 'prokb_ajax_get_employee_profile');

function prokb_ajax_create_employee() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if ($prokb_role !== 'director') {
        wp_send_json_error(array('message' => 'Нет прав для создания сотрудника'));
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
    $user_id = wp_create_user($email, $password, $email);
    
    if (is_wp_error($user_id)) {
        wp_send_json_error(array('message' => 'Ошибка создания пользователя'));
    }
    
    wp_update_user(array(
        'ID'           => $user_id,
        'display_name' => $name,
        'first_name'   => $name,
    ));
    
    update_user_meta($user_id, 'prokb_position', $position);
    update_user_meta($user_id, 'prokb_role', $role);
    update_user_meta($user_id, 'prokb_competencies', json_encode($competencies));
    update_user_meta($user_id, 'prokb_phone', $phone);
    update_user_meta($user_id, 'prokb_avatar_color', sprintf('#%06X', mt_rand(0, 0xFFFFFF)));
    
    wp_send_json_success(array(
        'message' => 'Сотрудник создан',
        'user_id' => $user_id,
    ));
}
add_action('wp_ajax_prokb_create_employee', 'prokb_ajax_create_employee');

function prokb_ajax_archive_employee() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if ($prokb_role !== 'director') {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $employee_id = intval($_POST['employee_id'] ?? 0);
    $reason = sanitize_text_field($_POST['reason'] ?? '');
    
    if (!$employee_id) {
        wp_send_json_error(array('message' => 'ID сотрудника не указан'));
    }
    
    update_user_meta($employee_id, 'prokb_is_archived', true);
    update_user_meta($employee_id, 'prokb_archive_reason', $reason);
    
    wp_send_json_success(array('message' => 'Сотрудник перемещён в архив'));
}
add_action('wp_ajax_prokb_archive_employee', 'prokb_ajax_archive_employee');

function prokb_ajax_restore_employee() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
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
    
    update_user_meta($employee_id, 'prokb_is_archived', false);
    delete_user_meta($employee_id, 'prokb_archive_reason');
    
    wp_send_json_success(array('message' => 'Сотрудник восстановлен'));
}
add_action('wp_ajax_prokb_restore_employee', 'prokb_ajax_restore_employee');

function prokb_ajax_add_employee_comment() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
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
    
    $comment_id = wp_insert_post(array(
        'post_type'    => 'prokb_employee_comment',
        'post_title'   => 'Комментарий от ' . date('d.m.Y'),
        'post_content' => $content,
        'post_status'  => 'publish',
        'post_author'  => $user_id,
    ));
    
    update_post_meta($comment_id, 'employee_id', $employee_id);
    update_post_meta($comment_id, 'is_private', true);
    
    wp_send_json_success(array(
        'message' => 'Комментарий добавлен',
        'comment' => array(
            'id'        => $comment_id,
            'content'   => $content,
            'author'    => prokb_get_user_data($user_id),
            'date'      => date('d.m.Y H:i'),
            'is_private'=> true,
        ),
    ));
}
add_action('wp_ajax_prokb_add_employee_comment', 'prokb_ajax_add_employee_comment');

/**
 * ============================================================================
 * AJAX ОБРАБОТЧИКИ - ЗАДАЧИ
 * ============================================================================
 */

function prokb_ajax_get_tasks() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $filter = sanitize_text_field($_POST['filter'] ?? 'all');
    $status = sanitize_text_field($_POST['status'] ?? '');
    
    $args = array(
        'post_type'      => 'prokb_task',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    );
    
    switch ($filter) {
        case 'my':
            $args['meta_query'] = array(
                array(
                    'key'   => 'assignee_id',
                    'value' => $user_id,
                ),
            );
            break;
        case 'created':
            $args['author'] = $user_id;
            break;
    }
    
    if ($status) {
        $args['meta_query'][] = array(
            'key'   => 'status',
            'value' => $status,
        );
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
    check_ajax_referer('prokb_nonce', 'nonce');
    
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
        'post_type'    => 'prokb_task',
        'post_title'   => $title,
        'post_content' => $description,
        'post_status'  => 'publish',
        'post_author'  => $user_id,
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
    
    wp_send_json_success(array(
        'message' => 'Задача создана',
        'task_id' => $task_id,
    ));
}
add_action('wp_ajax_prokb_create_task', 'prokb_ajax_create_task');

function prokb_ajax_update_task_status() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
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
 * AJAX ОБРАБОТЧИКИ - СООБЩЕНИЯ
 * ============================================================================
 */

function prokb_ajax_get_messages() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $section_id = intval($_POST['section_id'] ?? 0);
    
    if (!$section_id) {
        wp_send_json_error(array('message' => 'ID раздела не указан'));
    }
    
    $messages = get_posts(array(
        'post_type'      => 'prokb_message',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'meta_key'       => 'section_id',
        'meta_value'     => $section_id,
        'orderby'        => 'date',
        'order'          => 'ASC',
    ));
    
    $result = array();
    foreach ($messages as $message) {
        $result[] = prokb_format_message($message);
    }
    
    wp_send_json_success($result);
}
add_action('wp_ajax_prokb_get_messages', 'prokb_ajax_get_messages');

function prokb_ajax_send_message() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    
    $section_id = intval($_POST['section_id'] ?? 0);
    $content = sanitize_textarea_field($_POST['content'] ?? '');
    $is_critical = isset($_POST['is_critical']) && $_POST['is_critical'] === 'true';
    $parent_id = intval($_POST['parent_id'] ?? 0);
    
    if (!$section_id || empty($content)) {
        wp_send_json_error(array('message' => 'Недостаточно данных'));
    }
    
    $message_id = wp_insert_post(array(
        'post_type'    => 'prokb_message',
        'post_title'   => 'Сообщение от ' . date('d.m.Y H:i'),
        'post_content' => $content,
        'post_status'  => 'publish',
        'post_author'  => $user_id,
    ));
    
    if (is_wp_error($message_id)) {
        wp_send_json_error(array('message' => 'Ошибка отправки сообщения'));
    }
    
    update_post_meta($message_id, 'section_id', $section_id);
    update_post_meta($message_id, 'is_critical', $is_critical);
    update_post_meta($message_id, 'is_resolved', false);
    update_post_meta($message_id, 'parent_id', $parent_id);
    
    if ($is_critical) {
        $project_id = get_post_meta($section_id, 'project_id', true);
        
        $directors = get_users(array('meta_key' => 'prokb_role', 'meta_value' => 'director'));
        $gips = get_users(array('meta_key' => 'prokb_role', 'meta_value' => 'gip'));
        
        foreach (array_merge($directors, $gips) as $user) {
            prokb_create_notification($user->ID, 'critical', 'Критичное сообщение в проекте', $section_id);
        }
    }
    
    wp_send_json_success(array(
        'message'    => 'Сообщение отправлено',
        'message_id' => $message_id,
    ));
}
add_action('wp_ajax_prokb_send_message', 'prokb_ajax_send_message');

function prokb_ajax_resolve_message() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $message_id = intval($_POST['message_id'] ?? 0);
    
    if (!$message_id) {
        wp_send_json_error(array('message' => 'ID сообщения не указан'));
    }
    
    update_post_meta($message_id, 'is_resolved', true);
    
    wp_send_json_success(array('message' => 'Сообщение отмечено как решённое'));
}
add_action('wp_ajax_prokb_resolve_message', 'prokb_ajax_resolve_message');

/**
 * ============================================================================
 * AJAX ОБРАБОТЧИКИ - УВЕДОМЛЕНИЯ
 * ============================================================================
 */

function prokb_ajax_get_notifications() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    
    $notifications = get_posts(array(
        'post_type'      => 'prokb_notification',
        'posts_per_page' => 20,
        'post_status'    => 'publish',
        'meta_key'       => 'user_id',
        'meta_value'     => $user_id,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ));
    
    $result = array();
    foreach ($notifications as $notification) {
        $result[] = array(
            'id'        => $notification->ID,
            'type'      => get_post_meta($notification->ID, 'type', true),
            'message'   => $notification->post_title,
            'link'      => get_post_meta($notification->ID, 'link', true),
            'is_read'   => get_post_meta($notification->ID, 'is_read', true),
            'date'      => get_the_date('d.m.Y H:i', $notification),
        );
    }
    
    wp_send_json_success($result);
}
add_action('wp_ajax_prokb_get_notifications', 'prokb_ajax_get_notifications');

function prokb_ajax_read_notification() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $notification_id = intval($_POST['notification_id'] ?? 0);
    
    if ($notification_id) {
        update_post_meta($notification_id, 'is_read', true);
    }
    
    wp_send_json_success();
}
add_action('wp_ajax_prokb_read_notification', 'prokb_ajax_read_notification');

/**
 * ============================================================================
 * AJAX ОБРАБОТЧИКИ - ФАЙЛЫ
 * ============================================================================
 */

function prokb_ajax_upload_file() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $section_id = intval($_POST['section_id'] ?? 0);
    
    if (!$section_id) {
        wp_send_json_error(array('message' => 'ID раздела не указан'));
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
    
    $file_id = wp_insert_post(array(
        'post_type'    => 'prokb_file',
        'post_title'   => $_FILES['file']['name'],
        'post_status'  => 'publish',
    ));
    
    update_post_meta($file_id, 'section_id', $section_id);
    update_post_meta($file_id, 'file_url', $upload['url']);
    update_post_meta($file_id, 'file_path', $upload['file']);
    update_post_meta($file_id, 'status', 'pending');
    
    wp_send_json_success(array(
        'message' => 'Файл загружен',
        'file'    => array(
            'id'     => $file_id,
            'name'   => $_FILES['file']['name'],
            'url'    => $upload['url'],
            'status' => 'pending',
        ),
    ));
}
add_action('wp_ajax_prokb_upload_file', 'prokb_ajax_upload_file');

function prokb_ajax_get_files() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $section_id = intval($_POST['section_id'] ?? 0);
    
    $files = get_posts(array(
        'post_type'      => 'prokb_file',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'meta_key'       => 'section_id',
        'meta_value'     => $section_id,
    ));
    
    $result = array();
    foreach ($files as $file) {
        $result[] = array(
            'id'     => $file->ID,
            'name'   => $file->post_title,
            'url'    => get_post_meta($file->ID, 'file_url', true),
            'status' => get_post_meta($file->ID, 'status', true),
            'date'   => get_the_date('d.m.Y H:i', $file),
        );
    }
    
    wp_send_json_success($result);
}
add_action('wp_ajax_prokb_get_files', 'prokb_ajax_get_files');

function prokb_ajax_update_file_status() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    if (!in_array($prokb_role, array('director', 'gip'))) {
        wp_send_json_error(array('message' => 'Нет прав'));
    }
    
    $file_id = intval($_POST['file_id'] ?? 0);
    $status = sanitize_text_field($_POST['status'] ?? '');
    
    if (!$file_id || !$status) {
        wp_send_json_error(array('message' => 'Недостаточно данных'));
    }
    
    update_post_meta($file_id, 'status', $status);
    
    wp_send_json_success(array('message' => 'Статус файла обновлён'));
}
add_action('wp_ajax_prokb_update_file_status', 'prokb_ajax_update_file_status');

/**
 * ============================================================================
 * AJAX ОБРАБОТЧИКИ - ДАШБОРД
 * ============================================================================
 */

function prokb_ajax_get_dashboard_stats() {
    check_ajax_referer('prokb_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Не авторизован'));
    }
    
    $user_id = get_current_user_id();
    $prokb_role = get_user_meta($user_id, 'prokb_role', true);
    
    // Подсчёт проектов
    $project_args = array(
        'post_type'      => 'prokb_project',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    );
    
    $projects = get_posts($project_args);
    
    $total_projects = count($projects);
    $in_progress = 0;
    $total_sections = 0;
    $completed_sections = 0;
    
    foreach ($projects as $project) {
        $status = get_post_meta($project->ID, 'status', true);
        if ($status === 'in_work' || $status === 'in_expertise') {
            $in_progress++;
        }
        
        // Считаем разделы
        $sections = get_posts(array(
            'post_type'      => 'prokb_section',
            'posts_per_page' => -1,
            'meta_key'       => 'project_id',
            'meta_value'     => $project->ID,
        ));
        
        $total_sections += count($sections);
        
        foreach ($sections as $section) {
            $section_status = get_post_meta($section->ID, 'status', true);
            if ($section_status === 'completed') {
                $completed_sections++;
            }
        }
    }
    
    // Подсчёт сотрудников
    $employees = get_users(array(
        'meta_key' => 'prokb_role',
    ));
    $total_employees = count($employees);
    
    // Мои задачи
    $my_tasks = 0;
    if ($prokb_role === 'employee') {
        $tasks = get_posts(array(
            'post_type'      => 'prokb_task',
            'posts_per_page' => -1,
            'meta_query'     => array(
                array(
                    'key'   => 'assignee_id',
                    'value' => $user_id,
                ),
                array(
                    'key'   => 'status',
                    'value' => 'completed',
                    'compare' => '!=',
                ),
            ),
        ));
        $my_tasks = count($tasks);
    }
    
    wp_send_json_success(array(
        'total_projects'     => $total_projects,
        'in_progress'        => $in_progress,
        'total_sections'     => $total_sections,
        'completed_sections' => $completed_sections,
        'total_employees'    => $total_employees,
        'my_tasks'           => $my_tasks,
    ));
}
add_action('wp_ajax_prokb_get_dashboard_stats', 'prokb_ajax_get_dashboard_stats');

/**
 * ============================================================================
 * СОЗДАНИЕ ДЕМО-ДАННЫХ ПРИ АКТИВАЦИИ
 * ============================================================================
 */

function prokb_create_demo_data() {
    // Проверяем, есть ли уже пользователи
    $users = get_users(array('meta_key' => 'prokb_role'));
    
    if (!empty($users)) {
        return; // Демо-данные уже созданы
    }
    
    // Создаём директора
    $director_id = wp_create_user('ivanov@prokb.ru', wp_generate_password(12), 'ivanov@prokb.ru');
    if (!is_wp_error($director_id)) {
        wp_update_user(array(
            'ID'           => $director_id,
            'display_name' => 'Иванов Иван Иванович',
            'first_name'   => 'Иванов Иван Иванович',
        ));
        update_user_meta($director_id, 'prokb_position', 'Директор');
        update_user_meta($director_id, 'prokb_role', 'director');
        update_user_meta($director_id, 'prokb_avatar_color', '#3b82f6');
    }
    
    // Создаём ГИПа
    $gip_id = wp_create_user('sidorova@prokb.ru', wp_generate_password(12), 'sidorova@prokb.ru');
    if (!is_wp_error($gip_id)) {
        wp_update_user(array(
            'ID'           => $gip_id,
            'display_name' => 'Сидорова Анна Петровна',
            'first_name'   => 'Сидорова Анна Петровна',
        ));
        update_user_meta($gip_id, 'prokb_position', 'Главный инженер проекта');
        update_user_meta($gip_id, 'prokb_role', 'gip');
        update_user_meta($gip_id, 'prokb_competencies', json_encode(array('АР', 'КР', 'ОВ')));
        update_user_meta($gip_id, 'prokb_avatar_color', '#8b5cf6');
    }
    
    // Создаём сотрудника
    $employee_id = wp_create_user('petrov@prokb.ru', wp_generate_password(12), 'petrov@prokb.ru');
    if (!is_wp_error($employee_id)) {
        wp_update_user(array(
            'ID'           => $employee_id,
            'display_name' => 'Петров Сергей Николаевич',
            'first_name'   => 'Петров Сергей Николаевич',
        ));
        update_user_meta($employee_id, 'prokb_position', 'Инженер ПГС');
        update_user_meta($employee_id, 'prokb_role', 'employee');
        update_user_meta($employee_id, 'prokb_competencies', json_encode(array('КР', 'КЖ')));
        update_user_meta($employee_id, 'prokb_avatar_color', '#10b981');
    }
    
    // Создаём ещё сотрудников
    $employee2_id = wp_create_user('kuznetsova@prokb.ru', wp_generate_password(12), 'kuznetsova@prokb.ru');
    if (!is_wp_error($employee2_id)) {
        wp_update_user(array(
            'ID'           => $employee2_id,
            'display_name' => 'Кузнецова Елена Викторовна',
            'first_name'   => 'Кузнецова Елена Викторовна',
        ));
        update_user_meta($employee2_id, 'prokb_position', 'Инженер ОВиК');
        update_user_meta($employee2_id, 'prokb_role', 'employee');
        update_user_meta($employee2_id, 'prokb_competencies', json_encode(array('ОВ', 'ВК')));
        update_user_meta($employee2_id, 'prokb_avatar_color', '#f59e0b');
    }
}
add_action('init', 'prokb_create_demo_data');
