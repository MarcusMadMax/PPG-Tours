<?php get_header()?>

    <main>
    <div
        id="carouselExampleIndicators"
        class="carousel slide"
        data-bs-ride="carousel"
      >
        <div class="ppg-intro">
          <h1>Your Premier Destination Partner</h1>
          <h2>
            Specialising in inbound tour programs, Incentives,
            <span>Shore-X</span> and tourism services in New Zealand
          </h2>
        </div>
        <div class="carousel-indicators">
          <button
            type="button"
            data-bs-target="#carouselExampleIndicators"
            data-bs-slide-to="0"
            class="active"
            aria-current="true"
            aria-label="Slide 1"
          ></button>
          <button
            type="button"
            data-bs-target="#carouselExampleIndicators"
            data-bs-slide-to="1"
            aria-label="Slide 2"
          ></button>
          <button
            type="button"
            data-bs-target="#carouselExampleIndicators"
            data-bs-slide-to="2"
            aria-label="Slide 3"
          ></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img
              src="<?php echo get_template_directory_uri()?>/assets/img/slide/auckland-skyline-slider.png"
              class="d-block w-100"
              alt="Auckland"
            />
          </div>
          <div class="carousel-item">
            <img
              src="<?php echo get_template_directory_uri()?>/assets/img/slide/queenstown_lake.jpg"
              class="d-block w-100"
              alt="Queenstown"
            />
          </div>
          <div class="carousel-item">
            <img
              src="<?php echo get_template_directory_uri()?>/assets/img/slide/tauranga.jpg"
              class="d-block w-100"
              alt="Tauranga"
            />
          </div>
        </div>
        <button
          class="carousel-control-prev"
          type="button"
          data-bs-target="#carouselExampleIndicators"
          data-bs-slide="prev"
        >
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button
          class="carousel-control-next"
          type="button"
          data-bs-target="#carouselExampleIndicators"
          data-bs-slide="next"
        >
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
        <div class="box">
          <span></span>
          <span></span>
          <span></span>
        </div>
      </div>

      <!-------------------------------------------------->
      <!----------------- Image Link Section ------------------>
      <!-------------------------------------------------->

      <section class="img-link-section">
        <div class="img-links">
        <div class="img-link-about-wrapper mx-auto py-5">
            <a href="http://localhost/PPG-Tours/about-us">
              <div class="img-link-about">
                <h3 class="img-link-header">About us</h3>
                <p class="mb-0 px-xl-5">
                  PPG Tours, alongside our sister brand of PPG Events, pioneers
                  unique and high class travel experiences in New Zealand.
                  Rooted in Kiwi values of integrity and innovation, we proudly
                  hold the Fernmark licence, symbolising our commitment to
                  excellence. Recognised as a GSTC Travelife partner,
                  sustainability is at our core, ensuring minimal environmental
                  impact and uplifting local communities. Our dedicated teams at
                  PPG Tours and PPG Events craft unforgettable, authentic
                  journeys and experiences inviting you to join us in setting
                  new standards in travel and events.
                </p>
              </div>
              <img
                src="<?php echo get_template_directory_uri()?>/assets/img/images/maori-chief.jpg"
                alt="About us"
                class="my-3 my-lg-5"
              />
              <div class="img-link-about">
                <p class="px-xl-5">
                  PPG Tours is dedicated to unveiling the wonders of New Zealand
                  through exclusive collaborations with exceptional partners.
                  Our country's compact size hosts an astounding variety of
                  landscapes—lush subtropical forests, sun-kissed beaches,
                  awe-inspiring glaciers, towering mountains, and vast
                  plains—all within easy reach. We are unwavering in our
                  commitment to excellence, ensuring our guests receive the
                  utmost in service and hospitality. Each tour is meticulously
                  crafted to deliver unforgettable moments, creating lasting
                  impressions on every traveller's journey. At PPG Tours, our
                  pride stems from consistently surpassing expectations and
                  setting the bar for extraordinary tours. Join us to explore
                  the captivating beauty of New Zealand, where every experience
                  is exceptional, leaving treasured memories etched in your
                  heart.
                </p>
              </div>
            </a>
          </div>
          <div class="img-link">
            <a href="http://localhost/PPG-Tours/cruise/">
              <h3 class="img-link-header">Cruise</h3>
              <img src="<?php echo get_template_directory_uri()?>/assets/img/images/picton-ferry.jpg" alt="Cruises" />
            </a>
          </div>
          <div class="img-link">
            <a href="http://localhost/PPG-Tours/awards/">
              <h3 class="img-link-header">Awards</h3>
              <img
                src="<?php echo get_template_directory_uri()?>/assets/img/images/WINNERS-NZEA-AWARDS-2023---SMALL-ONLINE-25[32].png"
                alt="Winners NZEA awards 2023"
                class="awards-img"
              />
            </a>
          </div>
          <div class="img-link">
            <a href="http://localhost/PPG-Tours/destinations/">
              <h3 class="img-link-header">Destinations</h3>
              <img
                src="<?php echo get_template_directory_uri()?>/assets/img/images/hawkes-bay.jpg"
                alt="Destinations"
                class="destinations-img"
              />
            </a>
          </div>
          <div class="img-link">
            <a href="http://localhost/PPG-Tours/sustainability/">
              <h3 class="img-link-header">Sustainability</h3>
              <img
                src="<?php echo get_template_directory_uri()?>/assets/img/images/milford-sound.jpg"
                alt="Sustainibility"
                class="sustainability-img"
              />
            </a>
          </div>
        </div>
      </section>
      <aside></aside>
    </main>

<?php get_footer()?>