<?php
/**
 * Plugin Name: دیدگاه‌های آماده و ایموجی‌های سریع
 * Description: افزودن دیدگاه‌های آماده و ایموجی‌های سریع به فرم دیدگاه وردپرس و ووکامرس.
 * Version: 1.0.0
 * Author: Amirreza Shayesteh Far
 * Text Domain: quick-comments-emojis
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Quick_Comments_Emojis {

    public function __construct() {
        add_filter( 'comment_form_field_comment', [ $this, 'add_panel_after_comment_field' ] );
        add_action( 'wp_head', [ $this, 'print_styles' ] );
        add_action( 'wp_footer', [ $this, 'print_scripts' ] );
    }

    public function add_panel_after_comment_field( $field ) {

        $quick_comments = [
            'مطلب خیلی خوب بود، اما سوالی که هست...',
            'توضیحات کامل بود، اما می‌خوام بدونم...',
            'من درباره یه موضوعی سؤال دارم...',
        ];

        $emojis = [
            '😊','👍','🙏','🎉','✨','🔥','❤️','💯','😅','🤔','👌','🙌',
            '⭐️','📌','✅','🤨','🤩','😡','😎','✌️','👀','🚀','💜','🌝'
        ];

        ob_start();
        ?>
        <div class="fa-qc-wrap" dir="rtl">
            <div class="fa-qc-section">
                <div class="fa-qc-title">دیدگاه‌های آماده</div>
                <div class="fa-qc-items" role="list">
                    <?php foreach ( $quick_comments as $comment ) : ?>
                        <button type="button" class="fa-qc-item" data-text="<?php echo esc_attr( $comment ); ?>">
                            <?php echo esc_html( $comment ); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="fa-qc-section">
                <div class="fa-qc-title">ایموجی‌های آماده</div>
                <div class="fa-qc-emojis" role="list">
                    <?php foreach ( $emojis as $emoji ) : ?>
                        <button type="button" class="fa-qc-emoji" data-text="<?php echo esc_attr( $emoji ); ?>">
                            <?php echo esc_html( $emoji ); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php

        return $field . ob_get_clean();
    }

    public function print_styles() {
        ?>
        <style id="fa-quick-comments-css">
            .fa-qc-wrap{
                margin-top:14px;
                margin-bottom:16px;
                padding:14px;
                background:#fcfbff;
                border:1px solid #ece8ff;
                border-radius:12px;
            }
            .fa-qc-section{
                margin:10px 0 15px 0;
            }
            .fa-qc-title{
                font-weight:700;
                font-size:14px;
                margin-bottom:10px;
                color:#4b3aa6;
            }
            .fa-qc-items,
            .fa-qc-emojis{
                display:flex;
                flex-wrap:wrap;
                gap:14px 12px;
            }
            .fa-qc-item,
            .fa-qc-emoji{
                border:1px solid #e7e3ff;
                background:#fff;
                padding:10px 12px;
                border-radius:10px;
                cursor:pointer;
                font-size:13px;
                -webkit-tap-highlight-color:transparent;
                touch-action:manipulation;
            }
            .fa-qc-emoji{
                font-size:20px;
                line-height:1;
            }
            .fa-qc-item:hover,
            .fa-qc-emoji:hover{
                border-color:#6442fc;
                box-shadow:0 1px 0 rgba(100,66,252,0.12);
            }
            .fa-qc-wrap *{
                direction:rtl;
                text-align:right;
            }
        </style>
        <?php
    }

    public function print_scripts() {
        ?>
        <script id="fa-quick-comments-js">
            (function(){
                function closestForm(el){
                    while(el && el !== document){
                        if(el.tagName === 'FORM') return el;
                        el = el.parentNode;
                    }
                    return null;
                }

                function getTextarea(form, fromBtn){
                    if(!form) return null;

                    var holder = fromBtn.closest && fromBtn.closest('.comment-form-comment');
                    if(holder){
                        var ta1 = holder.querySelector('textarea');
                        if(ta1) return ta1;
                    }

                    var ta2 = form.querySelector('textarea#comment, textarea[name="comment"]');
                    if(ta2) return ta2;

                    return form.querySelector('textarea') || null;
                }

                function insertAtCursor(ta, text){
                    if(!ta) return;

                    ta.focus();

                    if(ta.hasAttribute('readonly')) ta.removeAttribute('readonly');
                    if(ta.disabled) ta.disabled = false;

                    var start = ta.selectionStart;
                    var end = ta.selectionEnd;

                    if(typeof start === 'number' && typeof end === 'number'){
                        var before = ta.value.slice(0, start);
                        var after  = ta.value.slice(end);
                        var insert = text;

                        var needsSpaceBefore = before && !/\s$/.test(before) && !/[.,!?…،؛‌:]$/.test(before.slice(-1));

                        if(needsSpaceBefore && !/^\s/.test(insert)){
                            insert = ' ' + insert;
                        }

                        ta.value = before + insert + after;

                        var pos = (before + insert).length;
                        ta.setSelectionRange(pos, pos);
                    } else {
                        ta.value += (ta.value ? ' ' : '') + text;
                    }

                    ta.dispatchEvent(new Event('input', {bubbles:true}));
                    ta.dispatchEvent(new Event('change', {bubbles:true}));

                    if(ta.scrollIntoView){
                        ta.scrollIntoView({
                            block:'nearest',
                            behavior:'smooth'
                        });
                    }
                }

                document.addEventListener('click', function(e){
                    var wrap = e.target.closest && e.target.closest('.fa-qc-wrap');
                    if(!wrap) return;

                    var btn = e.target.closest('.fa-qc-item, .fa-qc-emoji');
                    if(!btn) return;

                    e.preventDefault();

                    var form = closestForm(btn);
                    var ta = getTextarea(form, btn);
                    var txt = (btn.getAttribute('data-text') || btn.textContent || '').trim();

                    if(!ta || !txt) return;

                    insertAtCursor(ta, txt);

                    if(e.stopPropagation) e.stopPropagation();
                    if(e.stopImmediatePropagation) e.stopImmediatePropagation();

                    return false;
                }, false);
            })();
        </script>
        <?php
    }
}

new Quick_Comments_Emojis();
