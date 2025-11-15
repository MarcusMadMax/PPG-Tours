<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link
      href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300..700&family=Ubuntu+Mono:ital,wght@0,400;0,700;1,400;1,700&display=swap"
      rel="stylesheet"
    />

    <title>PPG Tours Home</title>

    <?php wp_head()?>

  </head>
  <body <?php body_class(); ?>>
      <header>
        <nav id="nav">
          <div class="logo">
            <a href="<?php echo 'http://localhost/PPG-tours/'; ?>"
              ><img
                src="<?php echo get_template_directory_uri()?>/assets/img/logos/PPG-Tours-Logo-All.svg"
                alt="PPG logo"
                class="desktop"
              />
              <img
                src="<?php echo get_template_directory_uri()?>/assets/img/logos/PPG-Tours-Logo-black.svg"
                alt="PPG logo"
                class="mobile"
              />
            </a>
          </div>
          <input type="checkbox" class="menu-btn" id="menu-btn" />
          <label for="menu-btn" class="menu-icon">
            <span class="menu-icon__line"></span>
          </label>
            
          <?php 
            wp_nav_menu(
              array( 
                'theme_location' => 'main-menu',
                'container' => 'ul',
                'menu_id' => 'nav-list'
                )
              );
          ?>
          
        </nav>
      </header>