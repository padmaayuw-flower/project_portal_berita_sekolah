<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $notificationType === 'admin' ? 'Komentar Baru Menunggu Moderasi' : 'Notifikasi Komentar Baru' }}</title>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #374151;
            background-color: #f9fafb;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 30px 40px;
            text-align: center;
        }
        .content {
            padding: 40px;
        }
        .comment-box {
            background-color: #f3f4f6;
            border-left: 4px solid #3b82f6;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .article-info {
            background-color: #eff6ff;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
            border: 1px solid #dbeafe;
        }
        .btn {
            display: inline-block;
            background-color: #3b82f6;
            color: white;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 6px;
            font-weight: 500;
            margin: 10px 5px 10px 0;
            transition: background-color 0.2s;
        }
        .btn:hover {
            background-color: #2563eb;
        }
        .btn-secondary {
            background-color: #6b7280;
        }
        .btn-secondary:hover {
            background-color: #4b5563;
        }
        .footer {
            background-color: #f9fafb;
            padding: 20px 40px;
            text-align: center;
            color: #6b7280;
            font-size: 14px;
            border-top: 1px solid #e5e7eb;
        }
        .user-info {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e5e7eb;
            margin-right: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1 style="margin: 0; font-size: 24px; font-weight: 600;">
                @if($notificationType === 'admin')
                    📝 Komentar Baru Menunggu Moderasi
                @elseif($notificationType === 'author')
                    💬 Komentar Baru pada Artikel Anda
                @else
                    💬 Komentar Baru di Artikel
                @endif
            </h1>
            <p style="margin: 10px 0 0 0; opacity: 0.9;">
                Padma School
            </p>
        </div>

        <!-- Content -->
        <div class="content">
            @if($notificationType === 'admin')
                <p>Halo Admin,</p>
                <p>Ada komentar baru yang menunggu persetujuan moderasi Anda di portal berita sekolah.</p>
            @elseif($notificationType === 'author')
                <p>Halo <strong>{{ $recipient->name }}</strong>,</p>
                <p>Ada orang yang berkomentar pada artikel yang Anda tulis!</p>
            @else
                <p>Halo <strong>{{ $recipient->name }}</strong>,</p>
                <p>Ada komentar baru di artikel yang pernah Anda komentari.</p>
            @endif

            <!-- Article Info -->
            <div class="article-info">
                <h3 style="margin: 0 0 10px 0; color: #1e40af; font-size: 18px;">
                    📄 {{ $article->title }}
                </h3>
                <p style="margin: 0; color: #6b7280; font-size: 14px;">
                    Ditulis oleh {{ $article->author->name ?? 'Unknown' }} •
                    {{ $article->published_at ? $article->published_at->format('d M Y') : 'Draft' }}
                </p>
            </div>

            <!-- Comment Info -->
            <div class="comment-box">
                <div class="user-info">
                    @if($comment->user->avatar)
                        <img src="{{ asset('storage/' . $comment->user->avatar) }}" alt="{{ $comment->user->name }}" style="width: 40px; height: 40px; border-radius: 50%; margin-right: 12px; object-fit: cover;">
                    @else
                        <div class="avatar">{{ substr($comment->user->name, 0, 1) }}</div>
                    @endif
                    <div>
                        <strong style="color: #1f2937;">{{ $comment->user->name }}</strong>
                        <br>
                        <span style="color: #6b7280; font-size: 12px;">
                            {{ $comment->created_at->format('d M Y H:i') }}
                        </span>
                    </div>
                </div>
                <div style="color: #374151; line-height: 1.6;">
                    {!! nl2br(e($comment->content)) !!}
                </div>
            </div>

            <!-- Action Buttons -->
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('news.show', $article->slug) }}" class="btn">
                    📖 Lihat Artikel & Komentar
                </a>

                @if($notificationType === 'admin')
                    <a href="{{ route('admin.comments.index') }}" class="btn btn-secondary">
                        ⚙️ Kelola Komentar
                    </a>
                @endif
            </div>

            @if($notificationType === 'admin')
                <div style="background-color: #fef3c7; border: 1px solid #f59e0b; border-radius: 6px; padding: 15px; margin: 20px 0;">
                    <p style="margin: 0; color: #92400e; font-size: 14px;">
                        <strong>⚠️ Perhatian:</strong> Komentar ini belum dipublikasikan dan menunggu persetujuan Anda.
                        Silakan periksa dan setujui komentar jika sesuai dengan kebijakan sekolah.
                    </p>
                </div>
            @endif

            <p style="color: #6b7280; font-size: 14px; margin-top: 30px;">
                Jika Anda tidak ingin menerima notifikasi ini lagi, Anda dapat mengubah pengaturan email di akun Anda.
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p style="margin: 0;">
                <strong>Padma School</strong><br>
                Portal Berita Sekolah • Sistem Manajemen Konten
            </p>
            <p style="margin: 10px 0 0 0; font-size: 12px;">
                Email ini dikirim secara otomatis. Jangan membalas email ini.
            </p>
        </div>
    </div>
</body>
</html>