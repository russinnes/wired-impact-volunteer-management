<?php
/**
 * Custom override template: opp-single-form.php
 * Place in: /wp-content/themes/YOUR-THEME/wired-impact-volunteer-management/
 * 
 * This displays who has signed up for the opportunity on the public page
 */

$opp = new WI_Volunteer_Management_Opportunity( $post->ID );
$options = new WI_Volunteer_Management_Options();
$use_honeypot = $options->get_option( 'use_honeypot' );
$form_heading_text = ( $opp->opp_meta['one_time_opp'] === 1 )
    ? __( 'Sign Up to Volunteer', 'wired-impact-volunteer-management' )
    : __( 'Express Interest in Volunteering', 'wired-impact-volunteer-management' );
?>

<?php echo apply_filters( 'wivm_sign_up_form_heading', '<h3 class="wivm-form-heading">' . $form_heading_text . '</h3>', $opp ); ?>

<!-- ==== Display Current Volunteers ==== -->
<?php
// Get all volunteers who have RSVPed for this opportunity
$volunteers = $opp->get_all_rsvped_volunteers();
$num_rsvped = $opp->get_number_rsvps();

if ( ! empty( $volunteers ) && $num_rsvped > 0 ) :
    ?>
    <div class="wivm-signed-up-list" style="margin: 2em 0; padding: 1.5em; background: #f9f9f9; border: 1px solid #ddd; border-radius: 8px;">
        <h4 style="margin-top: 0;">
            <?php 
            printf( 
                _n( '%d volunteer has signed up:', '%d volunteers have signed up:', $num_rsvped, 'wired-impact-volunteer-management' ), 
                $num_rsvped 
            ); 
            ?>
        </h4>
        <ul style="margin: 0.5em 0 0 1.5em; padding: 0; list-style: disc;">
            <?php foreach ( $volunteers as $volunteer ) : 
                $first_name = isset( $volunteer->meta['first_name'] ) ? $volunteer->meta['first_name'] : '';
                $last_name  = isset( $volunteer->meta['last_name'] ) ? $volunteer->meta['last_name'] : '';
                $full_name  = trim( $first_name . ' ' . $last_name );
                $full_name  = $full_name ?: __( 'Anonymous Volunteer', 'wired-impact-volunteer-management' );
            ?>
                <li>
                    <strong><?php echo esc_html( $full_name ); ?></strong>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php else : ?>
    <p style="padding: 1em; background: #f0f8ff; border-left: 4px solid #2196F3; margin: 2em 0;">
        <em><?php _e( 'No one has signed up yet — be the first!', 'wired-impact-volunteer-management' ); ?></em>
    </p>
<?php endif; ?>
<!-- ==== End Volunteer List ==== -->

<?php 
// Check if we should show the form
$show_form = true;
$form_type = isset( $opp->opp_meta['form_type'] ) ? $opp->opp_meta['form_type'] : 'built_in_form';

// Don't show if set to "No Form"
if ( $form_type === 'no_form' ) {
    $show_form = false;
}

// Check if volunteer limit reached
if ( isset( $opp->opp_meta['has_volunteer_limit'] ) && $opp->opp_meta['has_volunteer_limit'] == 1 ) {
    $volunteer_limit = isset( $opp->opp_meta['volunteer_limit'] ) ? intval( $opp->opp_meta['volunteer_limit'] ) : 0;
    if ( $volunteer_limit > 0 && $num_rsvped >= $volunteer_limit ) {
        $show_form = false;
    }
}

if ( $show_form && $form_type === 'built_in_form' ) : 
?>

    <div class="loading volunteer-opp-message" aria-live="polite"><?php _e( 'Loading&hellip;', 'wired-impact-volunteer-management' ); ?></div>

    <form id="volunteer-form" class="volunteer-form" method="post" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
        
        <?php if ( $use_honeypot == true ) : ?>
            <div class="first-name-wrap">
                <label for="firstname"><?php _e( 'First Name', 'wired-impact-volunteer-management' ); ?></label>
                <input type="text" name="firstname" id="firstname" class="firstname" tabindex="-1" autocomplete="off" />
            </div>
        <?php endif; ?>

        <div class="volunteer-first-name">
            <label for="volunteer_first_name"><?php _e( 'First Name', 'wired-impact-volunteer-management' ); ?> <span class="required">*</span></label>
            <input type="text" name="volunteer_first_name" id="volunteer_first_name" required="required" />
        </div>

        <div class="volunteer-last-name">
            <label for="volunteer_last_name"><?php _e( 'Last Name', 'wired-impact-volunteer-management' ); ?> <span class="required">*</span></label>
            <input type="text" name="volunteer_last_name" id="volunteer_last_name" required="required" />
        </div>

        <div class="volunteer-phone">
            <label for="volunteer_phone"><?php _e( 'Phone', 'wired-impact-volunteer-management' ); ?> <span class="required">*</span></label>
            <input type="tel" name="volunteer_phone" id="volunteer_phone" required="required" />
        </div>

        <div class="volunteer-email">
            <label for="volunteer_email"><?php _e( 'Email', 'wired-impact-volunteer-management' ); ?> <span class="required">*</span></label>
            <input type="email" name="volunteer_email" id="volunteer_email" required="required" />
        </div>

        <?php if ( $opp->opp_meta['one_time_opp'] == true ) : ?>
            <div class="volunteer-date">
                <label for="volunteer_date"><?php _e( 'Date Available', 'wired-impact-volunteer-management' ); ?> <span class="required">*</span></label>
                <input type="text" name="volunteer_date" id="volunteer_date" class="datepicker" required="required" />
            </div>
        <?php endif; ?>

        <input type="hidden" name="action" value="add_new_rsvp" />
        <input type="hidden" name="opp_id" value="<?php echo absint( $post->ID ); ?>" />
        <?php wp_nonce_field( 'add_new_rsvp', 'volunteer_rsvp_nonce' ); ?>

        <input type="submit" value="<?php esc_attr_e( 'Sign Up', 'wired-impact-volunteer-management' ); ?>" />

    </form>

<?php elseif ( !$show_form && $form_type !== 'no_form' ) : ?>
    
    <p><?php _e( 'We\'re sorry, but we\'re no longer accepting new volunteers for this opportunity. The volunteer limit has been reached.', 'wired-impact-volunteer-management' ); ?></p>

<?php endif; ?>
