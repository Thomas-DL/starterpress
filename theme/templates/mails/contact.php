<!DOCTYPE html>
<html>



  <body
    style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background-color: #f8f9fa; padding: 20px; border-radius: 5px;">
      <h1 style="color: #2c3e50; margin-bottom: 20px;">Nouveau message de contact</h1>

      <div style="background-color: #ffffff; padding: 20px; border-radius: 5px; margin-bottom: 20px;">
        <h2 style="color: #34495e; margin-bottom: 15px;">Informations du contact</h2>
        <p style="margin-bottom: 10px;"><strong>Nom complet:</strong>
          <?php echo $fname . ' ' . $lname; ?>
        </p>
        <p style="margin-bottom: 10px;"><strong>Email:</strong>
          <?php echo $email; ?>
        </p>
        <?php if (!empty($phone)) : ?>
        <p style="margin-bottom: 10px;"><strong>Téléphone:</strong>
          <?php echo $phone; ?>
        </p>
        <?php endif; ?>
      </div>

      <div style="background-color: #ffffff; padding: 20px; border-radius: 5px;">
        <h2 style="color: #34495e; margin-bottom: 15px;">Message</h2>
        <p style="white-space: pre-line;">
          <?php echo $message; ?>
        </p>
      </div>
    </div>
  </body>

</html>