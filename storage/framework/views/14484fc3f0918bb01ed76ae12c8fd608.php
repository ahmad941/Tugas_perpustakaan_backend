<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengingat Denda Keterlambatan</title>
</head>
<body style="margin: 0; padding: 24px; background-color: #f4f6f8; color: #263238; font-family: Arial, sans-serif; line-height: 1.6;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e1e6ea; border-radius: 8px;">
        <tr>
            <td style="padding: 28px;">
                <h1 style="margin: 0 0 20px; font-size: 22px; color: #263238;">Pengingat Denda Keterlambatan</h1>

                <p>Yth. <?php echo e($borrowing->user->nama); ?>,</p>
                <p>
                    Kami ingin mengingatkan bahwa masih terdapat denda keterlambatan yang belum tercatat lunas
                    pada akun Anda.
                </p>

                <table role="presentation" width="100%" cellspacing="0" cellpadding="8" style="margin: 20px 0; border-collapse: collapse; background-color: #f8fafb;">
                    <tr>
                        <td style="width: 42%;"><strong>Nomor peminjaman</strong></td>
                        <td><?php echo e($borrowing->id_borrowing); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Buku</strong></td>
                        <td><?php echo e(implode(', ', $bookTitles) ?: 'Informasi buku tidak tersedia'); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Batas pengembalian</strong></td>
                        <td><?php echo e($borrowing->tanggal_kembali?->format('d M Y') ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Lama keterlambatan</strong></td>
                        <td><?php echo e($lateDays); ?> hari</td>
                    </tr>
                    <tr>
                        <td><strong>Jumlah denda</strong></td>
                        <td>Rp<?php echo e(number_format($amount, 0, ',', '.')); ?></td>
                    </tr>
                </table>

                <p>Mohon segera melakukan pembayaran denda tersebut. Jika Anda telah membayar, silakan abaikan email ini atau hubungi petugas perpustakaan untuk konfirmasi.</p>
                <p>Terima kasih atas perhatian dan kerja sama Anda.</p>

                <p style="margin: 24px 0 0;">
                    Hormat kami,<br>
                    <strong>Horizon Library</strong>
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH C:\laragon\www\horizon-library\resources\views/emails/fine-reminder.blade.php ENDPATH**/ ?>