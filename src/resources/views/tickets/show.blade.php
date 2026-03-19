{{-- resources/views/tickets/show.blade.php --}}
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>チケット詳細</title>
</head>
<body>

<h1>チケット詳細</h1>

<p>ID：{{ $ticket->id }}</p>
<p>タイトル：{{ $ticket->title }}</p>
<p>説明：{{ $ticket->description }}</p>
<p>ステータス：{{ $ticket->status }}</p>
<p>優先度：{{ $ticket->priority }}</p>
<p>締切：{{ $ticket->due_date }}</p>

<p>作成者：{{ $ticket->creator->name }}</p>
<p>担当者：{{ $ticket->assignee->name ?? '未設定' }}</p>

<p>
    <a href="{{ route('tickets.edit', $ticket) }}">編集する</a>
</p>

</body>
</html>
