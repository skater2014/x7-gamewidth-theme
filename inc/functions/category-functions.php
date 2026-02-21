<?php 

/*
Gallery page for metabox
*/


function dess_post_meta_box() {

  add_meta_box(

      'dess_post_settings',

      __('Post Settings',''),

      'dess_post_meta_box_callback',

      'post'
    );

}

add_action( 'add_meta_boxes', 'dess_post_meta_box' );

//「投稿」にメタボックスを追加する add_meta_boxes s 複数形


function dess_post_meta_box_callback( $post ) {


  wp_nonce_field( 'dess_post_save_meta_box_data', 'dess_post_meta_box_nonce' );

  //show in homepage in meta box
  $show_in_homepage = get_post_meta( $post->ID, 'ex_show_in_homepage', true );
  
  $type = get_post_meta( $post->ID, 'page_featured_type', true );
  
//投稿編集画面のメタボックスhtml

  echo '<p><label for="show_in_homepage">Show in Homepage: </label>';


  echo '<input type="checkbox" id="show_in_homepage" name="ex_show_in_homepage" value="Yes" '.($show_in_homepage ==  'Yes' ? 'checked' : '' ).' /></p>';
  
  
  echo '<p><label for="video_type">'.__('Featured Type','').': </label><br/>';


  echo '<select id="video_type" name="dess_post[page_featured_type]"><option value="">Image</option><option value="youtube" '.($type == 'youtube' ? 'selected="selected"' : '').'>Youtube</option><option value="vimeo" '.($type == 'vimeo' ? 'selected="selected"' : '').'>Vimeo</option></select></p>';


  echo '<p><label for="video_id">'.__('Video ID','').': </label><br/>';


  echo '<input type="text" id="video_id" name="dess_post[page_video_id]" value="'.get_post_meta( $post->ID, 'page_video_id', true ).'" /></p>';

}


function dess_post_save_meta_box_data( $post_id ) {

  if ( ! isset( $_POST['dess_post_meta_box_nonce'] ) ) {


    return;


  }



  if ( ! wp_verify_nonce( $_POST['dess_post_meta_box_nonce'], 'dess_post_save_meta_box_data' ) ) {


    return;


  }


  if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {


    return;


  }


  if ( isset( $_POST['post_type'] ) && 'page' == $_POST['post_type'] ) {


    if ( ! current_user_can( 'edit_page', $post_id ) ) {
    
      return;

    }


  } else {

    if ( ! current_user_can( 'edit_post', $post_id ) ) {

      return;

    }

  }


  $show_in_homepage = sanitize_text_field( $_POST['ex_show_in_homepage'] );
  
  update_post_meta( $post_id, 'ex_show_in_homepage', $show_in_homepage );
  


  $arr = array();


  if (isset($_POST['dess_post'])){



  $arr = $_POST['dess_post'];


  }


  foreach ($arr as $key => $value) {


    $val = sanitize_text_field($value);


    update_post_meta( $post_id, $key, $val );

  }


}



?>