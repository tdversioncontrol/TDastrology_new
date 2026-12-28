{{-- One table design for the website and the astrologer portal. Only Bootstrap .table elements, so date pickers are left alone. --}}
<style>
    /* frame: one rounded outline, whatever wraps the table */
    .wrapper .table-responsive, .wrapper .table-theme, .wrapper .table-users { border: 1px solid #e6e0ea !important; border-radius: 14px !important; box-shadow: 0 8px 24px rgba(34,26,58,.06) !important; background: #fff; overflow-x: auto !important; }
    .wrapper table.table { width: 100%; margin: 0 !important; border: 0 !important; border-collapse: separate; border-spacing: 0; background: #fff; color: #3d3654; font-variant-numeric: tabular-nums; }

    /* title strip that sits above some tables */
    .wrapper .table-theme > .bg-pink, .wrapper .shadow-pink > .bg-pink.p-1 { background: #1d1533 !important; border: 0 !important; border-radius: 0 !important; padding: .75rem 1rem !important; text-align: left !important; }
    .wrapper .table-theme > .bg-pink, .wrapper .table-theme > .bg-pink *, .wrapper .shadow-pink > .bg-pink.p-1 * { color: #fff !important; font-weight: 700 !important; font-size: .95rem; }

    /* column headings */
    .wrapper table.table > thead > tr > th, .wrapper table.table > thead > tr > td, .wrapper table.table > thead.bg-red > tr > th { background: #1d1533 !important; color: #fff !important; border: 0 !important; padding: .85rem 1rem !important; font-size: .85rem; font-weight: 700 !important; white-space: nowrap; vertical-align: middle; }
    .wrapper table.table > thead, .wrapper table.table > thead > tr { background: #1d1533 !important; }
    /* headings directly under a title strip stay light, so there are not two dark bars */
    .wrapper .table-theme > .bg-pink + table.table > thead > tr > th { background: #f8f5fa !important; color: #221a3a !important; }

    /* rows: horizontal rules only */
    .wrapper table.table > tbody > tr > td, .wrapper table.table > tbody > tr > th, .wrapper table.table > tr > td { border: 0 !important; border-bottom: 1px solid #eee9f1 !important; padding: .8rem 1rem !important; vertical-align: middle; line-height: 1.45; }
    .wrapper table.table > tbody > tr:last-child > * { border-bottom: 0 !important; }
    .wrapper table.table > tbody > tr:nth-child(even) > * { background: #fbf9fc; }
    .wrapper table.table > tbody > tr:hover > * { background: #f5eff7; }
    .wrapper table.table > tbody > tr > th { color: #221a3a; font-weight: 600; }

    /* label and value tables such as Panchang: quiet label, strong value */
    .wrapper table.table:not(:has(thead)) > tbody > tr > td:first-child:nth-last-child(2) { width: 45%; color: #6b6480; }
    .wrapper table.table:not(:has(thead)) > tbody > tr > td:first-child:nth-last-child(2) * { color: inherit; }
    .wrapper table.table:not(:has(thead)) > tbody > tr > td:first-child:nth-last-child(2) + td { color: #221a3a; font-weight: 600; }

    /* rows built with columns instead of table tags (Panchang): same look */
    .wrapper .Choghadiya_img_day { padding: 0 !important; }
    .wrapper .Choghadiya_img_day > .row { margin: 0; padding: .8rem .35rem !important; border-bottom: 1px solid #eee9f1 !important; font-size: .95rem; }
    .wrapper .Choghadiya_img_day > .row:last-child { border-bottom: 0 !important; }
    .wrapper .Choghadiya_img_day > .row:nth-child(even) { background: #fbf9fc; }
    .wrapper .Choghadiya_img_day > .row:hover { background: #f5eff7; }
    .wrapper .Choghadiya_img_day > .row p { margin: 0 !important; }
    .wrapper .Choghadiya_img_day > .row > div:first-child p { color: #6b6480; font-weight: 400 !important; }
    .wrapper .Choghadiya_img_day > .row > div:last-child p { color: #221a3a; font-weight: 600; }
    .wrapper .shadow-pink.rounded:has(> .Choghadiya_img_day) { border: 1px solid #e6e0ea; border-radius: 14px !important; box-shadow: 0 8px 24px rgba(34,26,58,.06) !important; overflow: hidden; }

    .wrapper table.table img { border-radius: 8px; }
    @media (max-width: 575px) {
        .wrapper table.table > thead > tr > th, .wrapper table.table > tbody > tr > td, .wrapper table.table > tbody > tr > th { padding: .65rem .7rem !important; font-size: .85rem; }
    }
</style>
