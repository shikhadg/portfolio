<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Messages — Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}" />
  <style>
    .admin-wrap { max-width: 900px; margin: 0 auto; padding: 40px 24px 80px; }
    .admin-top { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; margin-bottom: 30px; }
    .admin-top h1 { font-family: var(--font-head); font-size: 1.6rem; }
    .admin-top .sub { color: var(--muted); font-size: 0.9rem; }
    .badge { background: var(--accent-soft); color: var(--accent-2); border: 1px solid var(--border-2); padding: 3px 10px; border-radius: 999px; font-size: 0.78rem; font-family: var(--font-mono); }
    .msg { background: var(--surface); border: 1px solid var(--border); border-radius: 14px; padding: 20px 22px; margin-bottom: 14px; transition: .2s; }
    .msg.unread { border-left: 3px solid var(--accent); }
    .msg-head { display: flex; flex-wrap: wrap; align-items: baseline; gap: 10px; justify-content: space-between; }
    .msg-head .who { font-family: var(--font-head); font-weight: 600; }
    .msg-head .mail { color: var(--accent-2); font-size: 0.85rem; }
    .msg-head time { color: var(--faint); font-size: 0.8rem; font-family: var(--font-mono); }
    .msg-subject { color: var(--muted); font-weight: 500; margin: 10px 0 4px; }
    .msg-body { color: var(--muted); font-size: 0.95rem; white-space: pre-wrap; }
    .msg-actions { display: flex; gap: 10px; margin-top: 14px; }
    .mini { font-size: 0.8rem; padding: 6px 12px; border-radius: 8px; border: 1px solid var(--border-2); background: var(--surface-2); color: var(--muted); cursor: pointer; transition: .2s; }
    .mini:hover { color: #fff; border-color: var(--accent); }
    .mini.danger:hover { border-color: #f87171; color: #fca5a5; }
    .empty { text-align: center; color: var(--faint); padding: 60px 0; }
    .pagination { margin-top: 24px; display: flex; gap: 6px; justify-content: center; flex-wrap: wrap; list-style: none; }
    .pagination a, .pagination span { padding: 6px 12px; border-radius: 8px; background: var(--surface); border: 1px solid var(--border); color: var(--muted); font-size: 0.85rem; }
    .pagination .active span { background: var(--accent); color: #0a0e1a; border-color: var(--accent); }
  </style>
</head>
<body>
  <div class="bg-glow glow-1" aria-hidden="true"></div>
  <div class="admin-wrap">
    <div class="admin-top">
      <div>
        <h1>Contact Messages</h1>
        <span class="sub">{{ $messages->total() }} total · <span class="badge">{{ $unread }} unread</span></span>
      </div>
      <div style="display:flex; gap:10px;">
        <a href="{{ route('home') }}" class="btn btn-ghost btn-sm">View site</a>
        <form method="POST" action="{{ route('admin.logout') }}">
          @csrf
          <button class="btn btn-ghost btn-sm" type="submit">Logout</button>
        </form>
      </div>
    </div>

    @if (session('status'))
      <div class="alert">{{ session('status') }}</div>
    @endif

    @forelse ($messages as $message)
      <div class="msg {{ $message->is_read ? '' : 'unread' }}">
        <div class="msg-head">
          <span class="who">{{ $message->name }} <a class="mail" href="mailto:{{ $message->email }}">&lt;{{ $message->email }}&gt;</a></span>
          <time>{{ $message->created_at->format('d M Y, H:i') }}</time>
        </div>
        @if ($message->subject)<p class="msg-subject">{{ $message->subject }}</p>@endif
        <p class="msg-body">{{ $message->message }}</p>
        <div class="msg-actions">
          <form method="POST" action="{{ route('admin.messages.read', $message) }}">
            @csrf @method('PATCH')
            <button class="mini" type="submit">{{ $message->is_read ? 'Mark unread' : 'Mark read' }}</button>
          </form>
          <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?');">
            @csrf @method('DELETE')
            <button class="mini danger" type="submit">Delete</button>
          </form>
        </div>
      </div>
    @empty
      <div class="empty">No messages yet. Submissions from the contact form will appear here.</div>
    @endforelse

    {{ $messages->links() }}
  </div>
</body>
</html>
