{{-- resources/views/tickets/create.blade.php --}}
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>チケット作成</title>
</head>
<body>

<h1>チケット作成</h1>

<form action="{{ route('tickets.store') }}" method="POST">
    @csrf

    <p>
        タイトル：<br>
        <input type="text" name="title">
    </p>

    <p>
        説明：<br>
        <textarea name="description"></textarea>
    </p>

    <p>
        ステータス：<br>
        <select name="status">
            <option value="todo">TODO</option>
            <option value="doing">DOING</option>
            <option value="done">DONE</option>
        </select>
    </p>

    <p>
        優先度：<br>
        <select name="priority">
            <option value="low">低</option>
            <option value="medium" selected>中</option>
            <option value="high">高</option>
        </select>
    </p>

    <p>
        締切日：<br>
        <input type="date" name="due_date">
    </p>

    <p>
        作成者（user_id）：<br>
        <select name="user_id">
            @foreach ($users as $u)
                <option value="{{ $u->id }}">{{ $u->name }}</option>
            @endforeach
        </select>
    </p>

    <p>
        担当者（assignee_id）：<br>
        <select name="assignee_id">
            <option value="">（未設定）</option>
            @foreach ($users as $u)
                <option value="{{ $u->id }}">{{ $u->name }}</option>
            @endforeach
        </select>
    </p>

    <button type="submit">保存</button>
</form>

</body>
</html>
