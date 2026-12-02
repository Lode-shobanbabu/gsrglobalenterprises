<?php

/**
 * GSR GLOBAL ENTERPRISES - Branded HTML & Plain-Text Email Templates
 */

if (!defined('GSR_MAIL_INTERNAL')) {
  http_response_code(403);
  exit('Direct access is not permitted.');
}

/**
 * Safely escape text for HTML email output.
 */
function gsrEscapeHtml(string $value): string
{
  return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Build Admin Notification Email sent to gsrglobalenterprises@gmail.com.
 *
 * @param array $data Sanitized enquiry fields
 * @param array $meta Submission metadata (referenceId, submittedAt, ipAddress)
 * @return array{subject: string, html: string, text: string}
 */
function buildAdminEnquiryEmail(array $data, array $meta): array
{
  $fullName    = gsrEscapeHtml($data['fullName']);
  $company     = gsrEscapeHtml($data['company']);
  $email       = gsrEscapeHtml($data['email']);
  $phone       = gsrEscapeHtml($data['phone']);
  $industry    = gsrEscapeHtml($data['industry']);
  $product     = gsrEscapeHtml($data['product']);
  $quantityRaw = $data['quantity'] !== '' ? $data['quantity'] : 'Not specified';
  $quantity    = gsrEscapeHtml($quantityRaw);
  $messageHtml = nl2br(gsrEscapeHtml($data['message']));

  $refId       = gsrEscapeHtml($meta['referenceId']);
  $submittedAt = gsrEscapeHtml($meta['submittedAt']);
  $ipAddress   = gsrEscapeHtml($meta['ipAddress']);

  $subject = 'New Procurement Enquiry: ' . $data['product'] . ' — ' . $data['company'];
  $telHref = 'tel:' . preg_replace('/[^\d+]/', '', $data['phone']);

  $html = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>New Procurement Enquiry</title>
</head>
<body style="margin:0;padding:0;background-color:#F4F8FC;font-family:'Segoe UI',Arial,Helvetica,sans-serif;color:#1E293B;-webkit-font-smoothing:antialiased;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#F4F8FC;padding:28px 14px;">
    <tr>
      <td align="center">
        <table role="presentation" width="640" cellspacing="0" cellpadding="0" border="0" style="max-width:640px;width:100%;background-color:#FFFFFF;border-radius:12px;overflow:hidden;border:1px solid #E2E8F0;box-shadow:0 4px 18px rgba(6,43,85,0.06);">
          <!-- Top Accent Strip -->
          <tr>
            <td style="background-color:#FF7900;height:5px;line-height:5px;font-size:0;">&nbsp;</td>
          </tr>
          <!-- Corporate Header -->
          <tr>
            <td style="background-color:#062B55;padding:26px 32px;">
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                <tr>
                  <td>
                    <div style="font-size:11px;font-weight:700;letter-spacing:1.6px;text-transform:uppercase;color:#FF7900;margin-bottom:6px;">
                      WEBSITE ENQUIRY ALERT
                    </div>
                    <h1 style="margin:0;font-size:21px;line-height:1.3;font-weight:700;color:#FFFFFF;">
                      GSR GLOBAL ENTERPRISES
                    </h1>
                    <p style="margin:4px 0 0 0;font-size:13px;color:#CBD5E1;">
                      Multi-Sector Procurement &amp; Supply Solutions
                    </p>
                  </td>
                  <!-- <td align="right" valign="top" style="font-size:12px;color:#E2E8F0;white-space:nowrap;">
                    <span style="display:inline-block;background-color:#0D3D70;border:1px solid rgba(255,255,255,0.18);border-radius:6px;padding:6px 10px;font-weight:600;">
                      Ref: {$refId}
                    </span>
                  </td> -->
                </tr>
              </table>
            </td>
          </tr>

          <!-- Intro Notice -->
          <tr>
            <td style="padding:26px 32px 14px 32px;">
              <h2 style="margin:0 0 8px 0;font-size:18px;font-weight:700;color:#062B55;">
                New Request for Procurement Quote
              </h2>
              <p style="margin:0;font-size:14px;line-height:1.6;color:#555B63;">
                A prospective client submitted an enquiry through the website contact form. Full details are provided below:
              </p>
            </td>
          </tr>

          <!-- Details Table -->
          <tr>
            <td style="padding:10px 32px 24px 32px;">
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;border:1px solid #E2E8F0;border-radius:8px;overflow:hidden;">
                <tr>
                  <td width="38%" style="padding:12px 14px;background-color:#F4F8FC;border-bottom:1px solid #E2E8F0;font-size:13px;font-weight:700;color:#062B55;">Full Name</td>
                  <td width="62%" style="padding:12px 14px;background-color:#FFFFFF;border-bottom:1px solid #E2E8F0;font-size:14px;color:#1E293B;font-weight:600;">{$fullName}</td>
                </tr>
                <tr>
                  <td style="padding:12px 14px;background-color:#F4F8FC;border-bottom:1px solid #E2E8F0;font-size:13px;font-weight:700;color:#062B55;">Company / Organization</td>
                  <td style="padding:12px 14px;background-color:#FFFFFF;border-bottom:1px solid #E2E8F0;font-size:14px;color:#1E293B;">{$company}</td>
                </tr>
                <tr>
                  <td style="padding:12px 14px;background-color:#F4F8FC;border-bottom:1px solid #E2E8F0;font-size:13px;font-weight:700;color:#062B55;">Business Email</td>
                  <td style="padding:12px 14px;background-color:#FFFFFF;border-bottom:1px solid #E2E8F0;font-size:14px;">
                    <a href="mailto:{$email}" style="color:#0D3D70;text-decoration:none;font-weight:600;">{$email}</a>
                  </td>
                </tr>
                <tr>
                  <td style="padding:12px 14px;background-color:#F4F8FC;border-bottom:1px solid #E2E8F0;font-size:13px;font-weight:700;color:#062B55;">Contact Number</td>
                  <td style="padding:12px 14px;background-color:#FFFFFF;border-bottom:1px solid #E2E8F0;font-size:14px;">
                    <a href="{$telHref}" style="color:#0D3D70;text-decoration:none;font-weight:600;">{$phone}</a>
                  </td>
                </tr>
                <tr>
                  <td style="padding:12px 14px;background-color:#F4F8FC;border-bottom:1px solid #E2E8F0;font-size:13px;font-weight:700;color:#062B55;">Industry Sector</td>
                  <td style="padding:12px 14px;background-color:#FFFFFF;border-bottom:1px solid #E2E8F0;font-size:14px;color:#1E293B;">{$industry}</td>
                </tr>
                <tr>
                  <td style="padding:12px 14px;background-color:#F4F8FC;border-bottom:1px solid #E2E8F0;font-size:13px;font-weight:700;color:#062B55;">Subject / Product Required</td>
                  <td style="padding:12px 14px;background-color:#FFFFFF;border-bottom:1px solid #E2E8F0;font-size:14px;color:#1E293B;font-weight:600;">{$product}</td>
                </tr>
                <tr>
                  <td style="padding:12px 14px;background-color:#F4F8FC;border-bottom:1px solid #E2E8F0;font-size:13px;font-weight:700;color:#062B55;">Quantity / Project Scope</td>
                  <td style="padding:12px 14px;background-color:#FFFFFF;border-bottom:1px solid #E2E8F0;font-size:14px;color:#1E293B;">{$quantity}</td>
                </tr>
                <tr>
                  <td valign="top" style="padding:12px 14px;background-color:#F4F8FC;font-size:13px;font-weight:700;color:#062B55;">Message &amp; Specifications</td>
                  <td style="padding:12px 14px;background-color:#FFFFFF;font-size:14px;line-height:1.65;color:#1E293B;">{$messageHtml}</td>
                </tr>
              </table>

              <!-- Reply Tip -->
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-top:20px;">
                <tr>
                  <td align="left">
                    <a href="mailto:{$email}?subject=Re:%20Procurement%20Enquiry%20-%20GSR%20Global%20Enterprises" style="display:inline-block;background-color:#FF7900;color:#FFFFFF;font-size:13px;font-weight:700;text-decoration:none;padding:11px 22px;border-radius:6px;">
                      Reply Directly to {$fullName}
                    </a>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Metadata Footer -->
          <tr>
            <td style="background-color:#F8FAFC;border-top:1px solid #E2E8F0;padding:16px 32px;font-size:12px;color:#64748B;line-height:1.6;">
              <strong>Submission Timestamp:</strong> {$submittedAt}<br>
              <!-- <strong>Client IP:</strong> {$ipAddress} &nbsp;|&nbsp; <strong>Reference:</strong> {$refId} -->
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
HTML;

  $text = "NEW PROCUREMENT ENQUIRY - GSR GLOBAL ENTERPRISES\n"
    // . "Reference: {$meta['referenceId']}\n"
    . "Submitted: {$meta['submittedAt']}\n"
    . "--------------------------------------------------\n"
    . "Full Name: {$data['fullName']}\n"
    . "Company / Organization: {$data['company']}\n"
    . "Business Email: {$data['email']}\n"
    . "Contact Number: {$data['phone']}\n"
    . "Industry: {$data['industry']}\n"
    . "Product / Service Required: {$data['product']}\n"
    . "Quantity / Requirements: {$quantityRaw}\n\n"
    . "Message:\n{$data['message']}\n"
    . "--------------------------------------------------\n"
    . "Client IP: {$meta['ipAddress']}\n";

  return [
    'subject' => $subject,
    'html'    => $html,
    'text'    => $text,
  ];
}

/**
 * Build Automatic User Confirmation Email.
 *
 * @param array $data Sanitized enquiry fields
 * @param array $meta Submission metadata (referenceId, submittedAt)
 * @return array{subject: string, html: string, text: string}
 */
function buildUserConfirmationEmail(array $data, array $meta): array
{
  $fullName    = gsrEscapeHtml($data['fullName']);
  $company     = gsrEscapeHtml($data['company']);
  $industry    = gsrEscapeHtml($data['industry']);
  $product     = gsrEscapeHtml($data['product']);
  $quantityRaw = $data['quantity'] !== '' ? $data['quantity'] : 'Not specified';
  $quantity    = gsrEscapeHtml($quantityRaw);
  $messageHtml = nl2br(gsrEscapeHtml($data['message']));
  $refId       = gsrEscapeHtml($meta['referenceId']);

  $subject = 'Thank You for Contacting GSR Global Enterprises';

  $html = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thank You for Contacting GSR Global Enterprises</title>
</head>
<body style="margin:0;padding:0;background-color:#F4F8FC;font-family:'Segoe UI',Arial,Helvetica,sans-serif;color:#1E293B;-webkit-font-smoothing:antialiased;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#F4F8FC;padding:28px 14px;">
    <tr>
      <td align="center">
        <table role="presentation" width="620" cellspacing="0" cellpadding="0" border="0" style="max-width:620px;width:100%;background-color:#FFFFFF;border-radius:12px;overflow:hidden;border:1px solid #E2E8F0;box-shadow:0 4px 18px rgba(6,43,85,0.06);">
          <!-- Top Orange Accent Line -->
          <tr>
            <td style="background-color:#FF7900;height:5px;line-height:5px;font-size:0;">&nbsp;</td>
          </tr>
          <!-- Corporate Brand Header -->
          <tr>
            <td style="background-color:#062B55;padding:28px 32px;text-align:left;">
              <div style="font-size:11px;font-weight:700;letter-spacing:1.6px;text-transform:uppercase;color:#FF7900;margin-bottom:6px;">
                ENQUIRY CONFIRMATION
              </div>
              <h1 style="margin:0;font-size:22px;line-height:1.3;font-weight:700;color:#FFFFFF;">
                GSR GLOBAL ENTERPRISES
              </h1>
              <p style="margin:4px 0 0 0;font-size:13px;color:#CBD5E1;">
                Your Trusted Multi-Sector Procurement &amp; Supply Partner
              </p>
            </td>
          </tr>

          <!-- Main Body -->
          <tr>
            <td style="padding:30px 32px 22px 32px;">
              <p style="margin:0 0 14px 0;font-size:16px;font-weight:600;color:#062B55;">
                Dear {$fullName},
              </p>
              <p style="margin:0 0 14px 0;font-size:14px;line-height:1.7;color:#334155;">
               Thank you for reaching out to <strong>GSR Global Enterprises</strong>. We confirm that we have received your procurement enquiry for <strong>{$product}</strong>.
              </p>
              <p style="margin:0 0 22px 0;font-size:14px;line-height:1.7;color:#334155;">
                Our sourcing and procurement team is reviewing your requirements and will respond promptly with relevant product specifications, pricing, and coordination details.
              </p>

              <!-- Submitted Summary Box -->
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#F4F8FC;border:1px solid #DCE7F3;border-left:4px solid #FF7900;border-radius:8px;">
                <tr>
                  <td style="padding:18px 20px;">
                    <div style="font-size:12px;font-weight:700;letter-spacing:0.8px;text-transform:uppercase;color:#062B55;margin-bottom:10px;">
                      Summary of Your Enquiry
                    </div>
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="font-size:13px;line-height:1.6;color:#334155;">
                      <tr>
                        <td width="38%" style="padding:4px 0;font-weight:600;color:#062B55;">Company:</td>
                        <td width="62%" style="padding:4px 0;">{$company}</td>
                      </tr>
                      <tr>
                        <td style="padding:4px 0;font-weight:600;color:#062B55;">Industry:</td>
                        <td style="padding:4px 0;">{$industry}</td>
                      </tr>
                      <tr>
                        <td style="padding:4px 0;font-weight:600;color:#062B55;">Requirement:</td>
                        <td style="padding:4px 0;">{$product}</td>
                      </tr>
                      <tr>
                        <td style="padding:4px 0;font-weight:600;color:#062B55;">Quantity / Scope:</td>
                        <td style="padding:4px 0;">{$quantity}</td>
                      </tr>
                      <tr>
                        <td valign="top" style="padding:4px 0;font-weight:600;color:#062B55;">Message:</td>
                        <td style="padding:4px 0;">{$messageHtml}</td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>

              <!-- Contact Strip -->
              <p style="margin:22px 0 8px 0;font-size:14px;line-height:1.65;color:#334155;">
                If your requirement is urgent, feel free to contact us directly:
              </p>
              <p style="margin:0;font-size:13.5px;line-height:1.7;color:#062B55;">
                <strong>Phone / WhatsApp:</strong> <a href="tel:+917989635764" style="color:#0D3D70;text-decoration:none;">+91 79896 35764</a><br>
                <strong>Email:</strong> <a href="mailto:gsrglobalenterprises@gmail.com" style="color:#0D3D70;text-decoration:none;">gsrglobalenterprises@gmail.com</a><br>
                <strong>Location:</strong> Visakhapatnam, Andhra Pradesh, India
              </p>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background-color:#062B55;padding:18px 32px;text-align:center;">
              <p style="margin:0 0 4px 0;font-size:12.5px;font-weight:600;color:#FF7900;">
                Your Requirements. Our Commitment. Reliable Supply Solutions.
              </p>
              <p style="margin:0;font-size:11.5px;color:#CBD5E1;">
                &copy; 2026 GSR Global Enterprises. All Rights Reserved.
              </p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
HTML;

  $text = "Dear {$data['fullName']},\n\n"
    . "Thank you for contacting GSR Global Enterprises.\n\n"
    . "We confirm that we have received your procurement enquiry for {$data['product']}.\n"
    . "Our procurement team is reviewing your specifications and will respond promptly.\n\n"
    . "Summary of Your Enquiry:\n"
    . "- Company: {$data['company']}\n"
    . "- Industry: {$data['industry']}\n"
    . "- Requirement: {$data['product']}\n"
    . "- Quantity / Scope: {$quantityRaw}\n"
    . "- Message: {$data['message']}\n\n"
    . "Direct Contact:\n"
    . "Phone / WhatsApp: +91 79896 35764\n"
    . "Email: gsrglobalenterprises@gmail.com\n"
    . "Visakhapatnam, Andhra Pradesh, India\n\n"
    . "Best regards,\n"
    . "GSR Global Enterprises\n";

  return [
    'subject' => $subject,
    'html'    => $html,
    'text'    => $text,
  ];
}
