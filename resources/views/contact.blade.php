@section('title')
Contact
@endsection
@extends('template')

@section('contact')

<div class="container contact-container">
  <div class="row contact-box">
    <!-- Left Side: Contact Info -->
    <div class="col-md-5 contact-info">
      <h4 class="fw-bold mb-4">Contact Information</h4>
      <p><strong>Address:</strong><br>
        No11 Jiliang Avenue, High-tech Zone,<br>
        Suizhou, Hubei, China<br>
        (Office No.2425, 4th floor, Hubei Kaili Special Vehicle Co., LTD.)
      </p>
      <p><strong>Telephone:</strong><br> +86 190 7117 7072</p>
      <p><strong>Mobile:</strong><br> +86 190 7117 7072</p>
      <p><strong>Email:</strong><br> <a href="mailto:kaihangauto@gmail.com">kaihangauto@gmail.com</a></p>
    </div>

    <!-- Right Side: Contact Form -->
    <div class="col-md-7 contact-form">
      <form>
        <div class="row mb-3">
          <div class="col-md-6">
            <div class="form-floating">
              <input type="text" class="form-control" id="name" placeholder="Your Name">
              <label for="name"><i class="bi bi-person-fill me-2"></i>Your Name</label>
            </div>
          </div>
          <div class="col-md-6 mt-3 mt-md-0">
            <div class="form-floating">
              <input type="email" class="form-control" id="email" placeholder="Email">
              <label for="email"><i class="bi bi-envelope-fill me-2"></i>E-mail*</label>
            </div>
          </div>
        </div>

        <div class="mb-3">
          <div class="form-floating">
            <input type="text" class="form-control" id="phone" placeholder="Phone">
            <label for="phone"><i class="bi bi-phone-fill me-2"></i>Phone*</label>
          </div>
        </div>

        <div class="mb-3">
          <div class="form-floating">
            <textarea class="form-control" placeholder="Leave your message here" id="content" style="height: 150px;"></textarea>
            <label for="content"><i class="bi bi-pencil-fill me-2"></i>Content*</label>
          </div>
        </div>

        <button type="submit" class="btn btn-outline-dark px-4 py-2 mt-2">Leave a message</button>
      </form>
    </div>
  </div>
</div>
@endsection
