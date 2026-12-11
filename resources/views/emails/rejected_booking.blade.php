<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Rejected</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f8f9fc; color: #0f1419;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f8f9fc; padding: 40px 20px;">
    <tr>
        <td align="center">

            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 540px; background-color: #ffffff; border-radius: 24px; overflow: hidden; box-shadow: 0 25px 60px -15px rgba(124, 58, 237, 0.2), 0 4px 20px -4px rgba(15, 20, 25, 0.05);">

                <tr>
                    <td style="background: linear-gradient(135deg, #4c1d95 0%, #7c3aed 45%, #6366f1 100%); padding: 48px 32px 44px 32px; text-align: center;">
                        <h1 style="color: #ffffff; margin: 0; font-size: 26px; font-weight: 800; letter-spacing: -0.02em; line-height: 1.2;">
                            Booking Rejected
                        </h1>
                        <p style="color: rgba(255, 255, 255, 0.88); margin: 10px 0 0 0; font-size: 14px; font-weight: 500;">
                            Hi {{ $booking->user->name ?? 'there' }}, an update on your request.
                        </p>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 32px 32px 24px 32px;">

                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center" style="margin: 0 auto 24px auto;">
                            <tr>
                                <td style="background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%); border: 1.5px solid #fecdd3; border-radius: 999px; padding: 9px 18px;">
                                    <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                                        <tr>
                                            <td style="padding-right: 7px;" valign="middle">
                                                <div style="width: 7px; height: 7px; background-color: #f43f5e; border-radius: 50%; box-shadow: 0 0 8px rgba(244, 63, 94, 0.6);"></div>
                                            </td>
                                            <td valign="middle">
                                                <span style="font-size: 11px; font-weight: 800; color: #9f1239; letter-spacing: 0.06em; text-transform: uppercase;">
                                                    Rejected
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>

                        <p style="font-size: 14px; line-height: 1.6; color: #475569; margin: 0 0 24px 0; text-align: center;">
                            Unfortunately, your booking request has been reviewed and rejected. Please submit a new request for a different date, time, or room, or contact {{ $booking->room->pic ?? 'Kompleks Pengurusan' }} for further assistance.
                        </p>

                        <div style="background: linear-gradient(135deg, #fafbff 0%, #f5f3ff 100%); border: 1px solid #eef1f8; border-radius: 16px; overflow: hidden; margin: 0 0 24px 0;">

                            <div style="padding: 16px 20px; border-bottom: 1px solid rgba(124, 58, 237, 0.1); text-align: center;">
                                <p style="margin: 0 0 4px 0; font-size: 9px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.12em;">Booking Reference</p>
                                <span style="font-family: 'SF Mono', Monaco, monospace; font-size: 14px; font-weight: 800; color: #7c3aed;">
                                        #{{ $booking->getId() }}
                                    </span>
                            </div>

                            <div style="padding: 16px 20px; border-bottom: 1px solid rgba(124, 58, 237, 0.08);">
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                    <tr>
                                        <td valign="middle" style="padding-left: 12px;">
                                            <p style="margin: 0 0 2px 0; font-size: 9px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.12em;">Room</p>
                                            <p style="margin: 0; font-size: 15px; font-weight: 800; color: #0f1419;">{{ $booking->room->name ?? 'Room Name' }}</p>
                                            @if(isset($booking->room) && $booking->room->building)
                                                <p style="margin: 2px 0 0 0; font-size: 11px; color: #64748b; font-weight: 500;">{{ $booking->room->building }}</p>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <div style="padding: 16px 20px;{{ isset($booking->purpose) && $booking->purpose ? ' border-bottom: 1px solid rgba(124, 58, 237, 0.08);' : '' }}">
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                    <tr>
                                        <td valign="middle" style="padding-left: 12px;">
                                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                                <tr>
                                                    <td>
                                                        <p style="margin: 0 0 2px 0; font-size: 9px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.12em;">Date</p>
                                                        <p style="margin: 0; font-size: 14px; font-weight: 700; color: #0f1419;">{{ \Carbon\Carbon::parse($booking->start_time)->format('D, d M Y') }}</p>
                                                    </td>
                                                    <td align="right">
                                                        <p style="margin: 0 0 2px 0; font-size: 9px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.12em;">Time</p>
                                                        <p style="margin: 0; font-size: 14px; font-weight: 700; color: #0f1419;">{{ \Carbon\Carbon::parse($booking->start_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($booking->end_time)->format('g:i A') }}</p>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            @if(isset($booking->purpose) && $booking->purpose)
                                <div style="padding: 16px 20px;">
                                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                        <tr>
                                            <td valign="middle" style="padding-left: 12px;">
                                                <p style="margin: 0 0 2px 0; font-size: 9px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.12em;">Purpose</p>
                                                <p style="margin: 0; font-size: 13px; font-weight: 600; color: #334155; line-height: 1.4;">{{ $booking->purpose }}</p>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            @endif
                            @if(isset($booking->notes) && $booking->notes)
                                <div style="padding: 16px 20px;">
                                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                        <tr>
                                            <td valign="middle" style="padding-left: 12px;">
                                                <p style="margin: 0 0 2px 0; font-size: 9px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.12em;">Rejection Reason</p>
                                                <p style="margin: 0; font-size: 13px; font-weight: 600; color: #334155; line-height: 1.4;">{{ $booking->notes }}</p>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            @endif

                        </div>

                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                            <tr>
                                <td align="center">
                                    <a href="{{ route('dashboard') }}" style="background: linear-gradient(135deg, #7c3aed 0%, #6366f1 100%); color: #ffffff; text-decoration: none; padding: 14px 36px; font-size: 13px; font-weight: 800; border-radius: 10px; display: inline-block; letter-spacing: -0.01em; box-shadow: 0 8px 20px -4px rgba(124, 58, 237, 0.4);">
                                        View My Bookings →
                                    </a>
                                </td>
                            </tr>
                        </table>

                    </td>
                </tr>

                <tr>
                    <td style="padding: 0 32px 28px 32px; text-align: center;">
                        <div style="height: 1px; background: linear-gradient(90deg, transparent, #eef1f8, transparent); margin-bottom: 20px;"></div>

                        <!-- MyBookingHPD Brand -->
                        <p style="margin: 0; font-size: 18px; font-weight: 800; letter-spacing: -0.03em; line-height: 1;">
                            <span style="color: #0f1419;">MyBooking</span><span style="color: #6366f1;">HPD</span>
                        </p>

                        <p style="margin: 6px 0 0 0; font-size: 11px; color: #94a3b8; font-weight: 500;">
                            Hospital Port Dickson · Room Booking System
                        </p>
                        <p style="margin: 10px 0 0 0; font-size: 10px; color: #cbd2e0; line-height: 1.5;">
                            This is an automated message. Please do not reply.
                        </p>
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>
