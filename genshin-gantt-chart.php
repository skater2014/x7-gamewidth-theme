<?php
/*
 * Template Name: Dynamic Gantt Chart Template
 */
?>

<?php get_header(); ?>

<style>
    #chart_div {
        width: 100%;
        height: 500px; /* グラフの高さを調整 */
    }
</style>

<div id="primary" class="content-area">
    <main id="main" class="site-main" role="main">

        <div id="chart_div"></div>

    </main><!-- #main -->
</div><!-- #primary -->

<?php get_footer(); ?>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    google.charts.load('current', {'packages':['gantt']});
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
        var data = new google.visualization.DataTable();
        data.addColumn('string', 'Task ID');
        data.addColumn('string', 'Task Name');
        data.addColumn('string', 'Resource');
        data.addColumn('date', 'Start Date');
        data.addColumn('date', 'End Date');
        data.addColumn('number', 'Duration');
        data.addColumn('number', 'Percent Complete');
        data.addColumn('string', 'Dependencies');

        // 本日の日付を取得
        var today = new Date();
        var todayYear = today.getFullYear();
        var todayMonth = today.getMonth();
        var todayDate = today.getDate();

        // 本日を起点として2ヶ月間の期間を設定
        var startDate = new Date(todayYear, todayMonth, todayDate);
        var endDate = new Date(todayYear, todayMonth + 2, todayDate);

        // 未来のイベントのデータを生成
        var futureEventsData = [
            ['FutureEvent1', 'Future Event 1', 'future', startDate, endDate, null, 100, null],
            ['FutureEvent2', 'Future Event 2', 'future', new Date(todayYear, todayMonth, todayDate + 5), new Date(todayYear, todayMonth + 1, todayDate + 5), null, 75, null],
            ['FutureEvent3', 'Future Event 3', 'future', new Date(todayYear, todayMonth, todayDate + 10), new Date(todayYear, todayMonth + 1, todayDate + 10), null, 50, null],
            ['FutureEvent4', 'Future Event 4', 'future', new Date(todayYear, todayMonth, todayDate + 15), new Date(todayYear, todayMonth + 1, todayDate + 15), null, 25, null],
        ];

        // 未来のイベントのデータを追加
        data.addRows(futureEventsData);

        // 本日の日付を目盛りに追加
        var ticks = [{v: startDate, f: startDate.toLocaleDateString()}];

        // 1週間ごとに目盛りに日付を追加
        for (var i = 1; i <= 7; i++) {
            var tickDate = new Date(todayYear, todayMonth, todayDate + (i * 7));
            ticks.push({v: tickDate, f: tickDate.toLocaleDateString()});
        }

        var options = {
            height: 400,
            gantt: {
                trackHeight: 30,
                // 日付の目盛りを設定
                hAxis: {
                    ticks: ticks
                }
            }
        };

        var chart = new google.visualization.Gantt(document.getElementById('chart_div'));

        chart.draw(data, options);

        // 1日ごとにグラフを更新
        setInterval(function() {
            // 本日の日付を取得
            var today = new Date();
            var todayYear = today.getFullYear();
            var todayMonth = today.getMonth();
            var todayDate = today.getDate();

            // 本日を起点として2ヶ月間の期間を設定
            var startDate = new Date(todayYear, todayMonth, todayDate);
            var endDate = new Date(todayYear, todayMonth + 2, todayDate);

            // データを更新
            futureEventsData[0][3] = startDate;
            futureEventsData[0][4] = endDate;

            // 未来のイベントのデータを更新
            data.setValue(0, 3, startDate);
            data.setValue(0, 4, endDate);

            // チャートを再描画
            chart.draw(data, options);
        }, 86400000); // 1日ごとのミリ秒数
    }
</script>
