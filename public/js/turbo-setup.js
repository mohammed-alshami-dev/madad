/* Turbo Drive: page changes swap <body> without a reload. Forms stay normal
   (they carry CSRF tokens and the donation form redirects to the payment gateway). */
Turbo.setFormMode('off');
Turbo.setProgressBarDelay(120);
