<?php 
    // style for plugin
    add_action( 'wp_head', function () {
    ?>
    <style>
        .alphabet-filter {
            margin-bottom: 15px;
        }
        .alphabet-filter button {
            margin: 2px;
            padding: 6px 10px;
            cursor: pointer;
            background: #d7e7f4;
            border: none;
            width: 42px;
            height: 42px;
        }
        .alphabet-filter button.active {
            background: #0073aa;
            color: #fff;
        }
        .perpetual-register-table {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }
        @media(min-width: 768px) {
            .perpetual-register-table {
                grid-template-columns: 1fr 1fr 1fr;
            }
        }
    </style>
    <?php
});


?>

<?php
/**
 * Plugin Name: Perpetual Register
 * Description: Manage Perpetual Register using CSV upload.
 * Version: 1.0.0
 * Author: Rohit Malakar
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Perpetual_Register {

    public function __construct() {
        register_activation_hook( __FILE__, [ $this, 'create_table' ] );
        add_action( 'admin_menu', [ $this, 'admin_menu' ] );
        add_action( 'admin_post_pr_upload_csv', [ $this, 'handle_csv_upload' ] );
        add_shortcode( 'perpetual_register', [ $this, 'render_register' ] );
    }

    public function create_table() {
        global $wpdb;

        $table_name = $wpdb->prefix . 'perpetual_register';
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset_collate;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
    }

    public function admin_menu() {
        add_menu_page(
            'Perpetual Register',
            'Perpetual Register',
            'manage_options',
            'perpetual-register',
            [ $this, 'admin_page' ],
            'dashicons-media-spreadsheet'
        );
    }

    public function admin_page() {
        if ( isset( $_GET['success'] ) ) {
            echo '<div class="notice notice-success is-dismissible">
                    <p>CSV uploaded successfully.</p>
                </div>';
        }
        ?>
        <div class="wrap">
            <h1>Perpetual Register</h1>
            <form method="post" enctype="multipart/form-data" action="<?php echo admin_url( 'admin-post.php' ); ?>">
            <input type="hidden" name="action" value="pr_upload_csv">
            <?php wp_nonce_field( 'pr_upload_csv', 'pr_nonce' ); ?>

            <table class="form-table">
                <tr>
                    <th>Upload CSV File</th>
                    <td>
                        <input type="file" name="pr_csv" accept=".csv" required>
                    </td>
                </tr>

                <tr>
                    <th>Upload Mode</th>
                    <td>
                        <label>
                            <input type="radio" name="upload_mode" value="replace" checked>
                            Replace existing register
                        </label><br>
                        <label>
                            <input type="radio" name="upload_mode" value="append">
                            Append to existing register
                        </label>
                    </td>
                </tr>
            </table>

            <?php submit_button( 'Upload CSV' ); ?>
        </form>
        </div>
        <?php
    }
    
    // main funciton 
    public function handle_csv_upload() {

        // Security check
        if ( ! isset( $_POST['pr_nonce'] ) ||
            ! wp_verify_nonce( $_POST['pr_nonce'], 'pr_upload_csv' ) ) {
            wp_die( 'Security check failed' );
        }

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( 'Unauthorized access' );
        }

        if ( empty( $_FILES['pr_csv']['tmp_name'] ) ) {
            wp_die( 'No file uploaded' );
        }

        $file = $_FILES['pr_csv'];

        // Validate CSV
        $file_type = wp_check_filetype( $file['name'] );
        if ( $file_type['ext'] !== 'csv' ) {
            wp_die( 'Only CSV files are allowed' );
        }

        $upload_mode = sanitize_text_field( $_POST['upload_mode'] );

        global $wpdb;
        $table_name = $wpdb->prefix . 'perpetual_register';

        // Replace mode
        if ( $upload_mode === 'replace' ) {
            $wpdb->query( "TRUNCATE TABLE $table_name" );
        }

        // Read CSV
        $handle = fopen( $file['tmp_name'], 'r' );
        if ( ! $handle ) {
            wp_die( 'Unable to read CSV file' );
        }

        // Skip header row
        fgetcsv( $handle );

        while ( ( $row = fgetcsv( $handle, 1000, ',' ) ) !== false ) {

            $name = sanitize_text_field( $row[0] );

            if ( empty( $name ) ) {
                continue;
            }

            $wpdb->insert(
                $table_name,
                [
                    'name' => $name,
                ],
                [ '%s' ]
            );
        }

        fclose( $handle );

        wp_redirect( admin_url( 'admin.php?page=perpetual-register&success=1' ) );
        exit;
    }

    // render register
    public function render_register() {

        global $wpdb;
        $table_name = $wpdb->prefix . 'perpetual_register';

        $results = $wpdb->get_results(
            "SELECT name FROM $table_name ORDER BY LOWER(name) ASC"
        );

        if ( empty( $results ) ) {
            return '<p>No records found.</p>';
        }

        ob_start();
        ?>
        <div class="perpetual-register">

            <!-- Alphabet Filter -->
            <div class="alphabet-filter">
                <?php foreach ( range('A', 'Z') as $letter ) : ?>
                    <button class="filter-btn" data-letter="<?php echo $letter; ?>">
                        <?php echo $letter; ?>
                    </button>
                <?php endforeach; ?>
                <button class="filter-btn active" data-letter="all">All</button>
            </div>

            <!-- Register Table -->
            <h2>Names</h2>
            <div class="perpetual-register-table">
                <?php foreach ( $results as $row ) : 
                        $first_letter = strtoupper( substr( trim( $row->name ), 0, 1 ) );
                    ?>
                        <div class="register-row" data-letter="<?php echo esc_attr( $first_letter ); ?>">
                            <div><?php echo esc_html( $row->name ); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>

        </div>

        <?php
        return ob_get_clean();
    }
  
}

new Perpetual_Register();


// sorting js function 
add_action( 'wp_footer', function () {
    ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const buttons = document.querySelectorAll('.filter-btn');
            const rows = document.querySelectorAll('.register-row');

            buttons.forEach(btn => {
                btn.addEventListener('click', function () {

                    buttons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    const letter = this.dataset.letter;

                    rows.forEach(row => {
                        if (letter === 'all' || row.dataset.letter === letter) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>
    <?php
});

