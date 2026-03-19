{{-- resources/views/tickets/index.blade.php --}}
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>チケット一覧</title>
</head>
<body>
    <h1>★チケット一覧★</h1>

    {{-- 新規作成ボタン --}}
    <p>
        <a href="{{ route('tickets.create') }}">＋ チケットを作成</a>
    </p>

    {{-- チケットが0件の場合 --}}
    @if ($tickets->isEmpty())
        <p>チケットはありません。</p>
    @else
        <table border="5" cellpadding="8">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>タイトル</th>
                    <th>ステータス</th>
                    <th>担当者</th>
                    <th>期限</th>
                    <th>作成者</th>
                    <th>詳細</th>
                </tr>
            </thead>
            <tbody>

                {{-- $tickets は Controller で渡したデータ --}}
                {{-- $ticket は今処理している1件分 --}}
                @foreach ($tickets as $ticket)
                    <tr>
                        <td>{{ $ticket->id }}</td>
                        <td>{{ $ticket->title }}</td>
                        <td>{{ $ticket->status }}</td>

                        {{-- 担当者（nullの場合は「未設定」と表示） --}}
                        <td>
                            {{ $ticket->assignee ? $ticket->assignee->name : '未設定' }}
                        </td>

                        <td>{{ $ticket->due_date }}</td>
                        
                        {{-- 作成者 --}}
                        <td>{{ $ticket->creator->name }}</td>

                        <td>
                            <a href="{{ route('tickets.show', $ticket) }}">詳細</a>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>

        {{-- ページネーション --}}
        <div style="margin-top: 20px;">
            {{ $tickets->links() }}
        </div>
    @endif
</body>
</html>