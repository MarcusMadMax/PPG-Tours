<?php get_header()?>

<main>
      <h1 class="mb-lg-0">
        Contact us
      </h1>
      <p class="contact-intro">
        Embark on an exceptional voyage with PPG Tours, where excellence in
        cruising meets the breathtaking diversity of New Zealand.
      </p>
      <div class="d-md-flex justify-content-between">
        <section class="contact-form-wrapper me-md-5 me-xl-0">
          <section class="cruise-enquiries">
            <h2>Cruise enquiries</h2>
            <div class="cruise-enquiry-wrapper">
              <a href="mailto:cruise@ppgtours.co.nz">
                <i class="fa-solid fa-envelope"></i>
                cruise@ppgtours.co.nz</a
              >
              <a href="tel:64 9 30 4 0036">
                <i class="fa-solid fa-phone"></i>
                +64 9 30 4 0036</a
              >
            </div>
          </section>
          <hr />
          <section class="general-inquiries">
            <h2>General enquiries</h2>
            <div class="contact-form-section"><?php the_content()?></div>
          </section>
        </section>
        <section class="contact-pics-wrapper img-section">
            <img
              src="<?php echo get_template_directory_uri()?>/assets/img/images/auckland-skyline-contact.png"
              alt="Auckland skyline"
            />
            <img
              class="mt-md-5"
              src="<?php echo get_template_directory_uri()?>/assets/img/images/dunedin.png"
              alt="Rocky coastline"
            />
          </section>
        </div>
      </main>

<?php get_footer()?>