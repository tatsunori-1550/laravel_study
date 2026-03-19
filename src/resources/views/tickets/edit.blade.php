{{-- resources/views/tickets/edit.blade.php --}}
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>チケット編集</title>
</head>
<body>

<h1>チケット編集</h1>

<form action="{{ route('tickets.update', $ticket) }}" method="POST">
    @csrf
    @method('PUT')

    <p>
        タイトル：<br>
        <input type="text" name="title" value="{{ $ticket->title }}">
    </p>

    <p>
        説明：<br>
        <textarea name="description">{{ $ticket->description }}</textarea>
    </p>

    <p>
        ステータス：<br>
        <select name="status">
            @foreach (['todo','doing','done'] as $s)
                <option value="{{ $s }}" @selected($ticket->status === $s)>{{ $s }}</option>
            @endforeach
        </select>
    </p>

    <p>
        優先度：<br>
        <select name="priority">
            @foreach (['low','medium','high'] as $p)
                <option value="{{ $p }}" @selected($ticket->priority === $p)>{{ $p }}</option>
            @endforeach
        </select>
    </p>

    <p>
        締切：<br>
        <input type="date" name="due_date" value="{{ $ticket->due_date }}">
    </p>

    <p>
        担当者：<br>
        <select name="assignee_id">
            <option value="">未設定</option>
            @foreach ($users as $u)
                <option value="{{ $u->id }}" @selected($ticket->assignee_id == $u->id)>
                    {{ $u->name }}
                </option>
            @endforeach
        </select>
    </p>

    <button type="submit">更新する</button>
</form>

</body>
</html>
