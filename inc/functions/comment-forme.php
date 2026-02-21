<?php
// --------------------
// コメントフォームのカスタムフィールド
// --------------------
add_filter( 'comment_form_default_fields', 'comment_form_custom_fields_en' );
function comment_form_custom_fields_en( $fields ) {
  $commenter  = wp_get_current_commenter();
  $req        = get_option( 'require_name_email' );
  $aria_req   = $req ? " aria-required='true' required" : '';

  $fields['author'] = '<p class="comment-form-author">
    <label for="author">Name</label> ' . ( $req ? '<span class="required">*</span>' : '' ) . '
    <input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '" size="30"' . $aria_req . ' />
  </p>';

  $fields['email'] = '<p class="comment-form-email">
    <label for="email">Email</label> ' . ( $req ? '<span class="required">*</span> <span class="small">(Your email address will not be published.)</span>' : '' ) . '
    <input id="email" name="email" type="text" value="' . esc_attr( $commenter['comment_author_email'] ) . '" size="30"' . $aria_req . ' />
  </p>';

  $fields['url'] = '';

  return $fields;
}

// --------------------
// コメントフォーム全体のレイアウト
// --------------------
add_filter( 'comment_form_defaults', 'comment_form_custom_en' );
function comment_form_custom_en( $form ) {
  global $user_identity, $post;
  $req = get_option( 'require_name_email' );
  $required_text = '<span class="required">*</span> Required fields.';

  $form['comment_field'] = '<p class="comment-form-comment">
    <label for="comment">Comment</label>
    <textarea id="comment" name="comment" cols="45" rows="8" aria-required="true" required></textarea>
  </p>';

  $form['must_log_in'] = '<p class="must-log-in">' . sprintf(
    'You must <a href="%s">log in</a> to post a comment.',
    wp_login_url( get_permalink( $post->ID ) )
  ) . '</p>';

  $form['logged_in_as'] = '<p class="logged-in-as">' . sprintf(
    'Logged in as <a href="%1$s">%2$s</a>. <a href="%3$s" title="Log out of this account">Log out?</a>',
    admin_url( 'profile.php' ),
    $user_identity,
    wp_logout_url( get_permalink( $post->ID ) )
  ) . '</p>';

  $form['comment_notes_before'] = '<p class="comment-notes">' . ( $req ? $required_text : '' ) . '</p>';
  $form['comment_notes_after']  = '';
  $form['id_form']              = 'commentform';
  $form['id_submit']            = 'submit';
  $form['title_reply']          = 'Leave a Reply';
  $form['title_reply_to']       = 'Reply to %s';
  $form['cancel_reply_link']    = '(Cancel reply)';
  $form['label_submit']         = 'Post Comment';

  return $form;
}

// --------------------
// コメントリストカスタム
// --------------------
function my_comment_list_en( $comment, $args, $depth ) {
  $GLOBALS['comment'] = $comment; ?>
  <li <?php comment_class(); ?> id="comment-<?php comment_ID(); ?>">
    <div class="clearfix">
      <div class="comment-author clearfix">
        <?php echo get_avatar( $comment->comment_author_email, 65 ); ?>
        <p class="comment-author-name"><?php comment_author_link(); ?> <span class="says">says:</span></p>
        <p class="comment-meta">
          <a href="<?php echo esc_url( get_comment_link( $comment->comment_ID ) ); ?>">
            <?php comment_date(); ?> <span><?php comment_time(); ?></span>
          </a><br />
          <?php edit_comment_link( '(Edit)' ); ?>
        </p>
      </div>
      <div class="comment-body">
        <?php if ( $comment->comment_approved == '0' ) : ?>
          <p><em>Your comment is awaiting moderation.</em></p>
        <?php endif; ?>
        <?php comment_text(); ?>
        <p class="reply">
          <?php comment_reply_link( array_merge( $args, array(
            'reply_text' => 'Reply',
            'depth' => $depth,
            'max_depth' => $args['max_depth'],
          ) ) ); ?>
        </p>
      </div>
    </div>
  </li>
<?php }
