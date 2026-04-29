@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <div class="mb-3">
            <label for="inputName" class="form-label">Название</label>
            <input type="text" class="form-control" id="inputName" value="{{ $data['name'] }}">
        </div>

        <div class="mb-3">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1" @checked(!is_null($data['text']['id']))>
                <label class="form-check-label" for="inlineRadio1">Текстовое сообщение</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2" @checked(!is_null($data['media']['id']))>
                <label class="form-check-label" for="inlineRadio2">Медиа сообщение</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio3" value="option3" @checked(!empty($data['mediaGroup']['files']))>
                <label class="form-check-label" for="inlineRadio3">Группа медиа файлов</label>
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="protectedContent" @checked($data['protectedContent'])>
                    <label class="form-check-label" for="protectedContent">
                        Защитить сообщение от пересылки и копирования
                    </label>
                </div>
            </div>
            <div class="mb-3 {{ empty($data['mediaGroup']['files']) && is_null($data['media']['id']) ? 'd-none' : '' }}">
                <label class="form-check-label"><b>{{ $data['optimizePost']['message'] }}</b></label>
            </div>
        </div>

        <div class="mb-3 {{ is_null($data['text']['id']) ? 'd-none' : '' }}" id="messageBlock">
            <div class="mb-3">
                <input type="hidden" class="form-control" id="messageTextId" name="name" value="{{ $data['text']['id'] }}" required>
                <label for="messageText" class="form-label" id="labelMessageText">Текст сообщения (0 из 4090)</label>
                <textarea class="form-control" id="messageText" rows="3" maxlength="4090">{{ $data['text']['content'] ?? '' }}</textarea>
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" @checked($data['text']['webPagePreview']) value="" id="webPagePreview">
                    <label class="form-check-label" for="webPagePreview">
                        Показывать превью ссылки
                    </label>
                </div>
            </div>
            <div class="mb-3">
                <label for="inputMessageTextType">Разметка</label>
                <select class="form-control" id="inputMessageTextType" name="timeZone" required>
                    @foreach($data['text']['types'] as $textType)
                        <option value="{{ $textType['id'] }}" @selected($textType['id'] == $data['text']['type'])>{{ $textType['name'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-check">
                <input class="form-check-input addButton" type="checkbox" @checked(!empty($data['buttons']['items']))>
                <label class="form-check-label" for="addButton">
                    Добавить кнопки
                </label>
            </div>
        </div>

        <div class="mb-3 {{ is_null($data['media']['id']) ? 'd-none' : ''}}" id="messageMedia">
            <div class="mb-3">
                <label class="form-label" for="mediaTitle" id="labelMediaCaption">Описание (0 из 1000)</label>
                <textarea class="form-control" id="mediaTitle" rows="3" maxlength="1000">{{ $data['media']['caption'] }}</textarea>
            </div>
            <div class="mb-3">
                <label for="inputMessageMediaType">Тип файла</label>
                <select class="form-control" id="inputMessageMediaType" name="timeZone" required>
                    @foreach($data['mediaTypes'] as $mediaType)
                        <option value="{{ $mediaType['type'] }}" @selected($mediaType['type'] == $data['media']['type'])>{{ $mediaType['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <p><a href="{{ $data['media']['link'] }}">{{ $data['media']['name'] }}</a></p>
            </div>
            <div class="mb-3">
                <label for="mediaFile" class="form-label">Заменить файл</label>
                <input type="file" class="form-control" id="mediaFile" name="mediaFile">
            </div>

            <div class="form-check">
                <input class="form-check-input addButton" type="checkbox" @checked(!empty($data['buttons']['items']))>
                <label class="form-check-label" for="addButton">
                    Добавить кнопки
                </label>
            </div>
        </div>

        <div class="mb-3 {{ empty($data['mediaGroup']['files']) ? 'd-none' : '' }}" id="messageMediaGroup">
            <div class="mb-3">
                <label class="form-label" for="mediaGroupTitle" id="labelMediaGroup">Описание (0 из 1000)</label>
                <textarea class="form-control" id="mediaGroupTitle" rows="3" maxlength="1000">{{ $data['mediaGroup']['caption'] }}</textarea>
            </div>
            <div class="mb-3">
                <table class="table">
                    <thead>
                    <tr>
                        <th scope="col">№</th>
                        <th scope="col">Тип</th>
                        <th scope="col">Ссылка</th>
                        <th scope="col">Действия</th>
                    </tr>
                    </thead>
                    <tbody id="mediaTable">
                    @foreach($data['mediaGroup']['files'] as $media)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $media['type'] }}</td>
                            <td><a href="{{ $media['link'] }}" data-item-id="{{ $loop->iteration }}" target="_blank">Файл</a></td>
                            <td>
                                <a href="#" data-item-id="{{ $loop->iteration }}" class="btn btn-danger btn-sm deleteItemMediaBtn">Удалить</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h3>Медиа файлы</h3>
                        <p>Загрузите документы:</p>
                        <div class="input-group mb-3">
                            <input type="file" class="form-control" id="fileInput">
                            <button class="btn btn-primary" id="uploadButton" type="button">Загрузить</button>
                        </div>
                        <div id="fileList" class="list-group">
                            <!-- Здесь будет отображаться список загруженных документов -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-3 {{ empty($data['buttons']['items']) ? 'd-none' : '' }}" id="messageButton">
            <div class="mb-3">
                <table class="table table-responsive" data-reorderable-rows="true" data-use-row-attr-func="true">
                    <thead>
                    <tr>
                        <th scope="col">№</th>
                        <th scope="col">Надпись</th>
                        <th scope="col">Тип кнопки</th>
                        <th scope="col">Ссылка</th>
                        <th scope="col">Персональная ссылка</th>
                        <th scope="col">Строка</th>
                        <th scope="col">Колонка</th>
                        <th scope="col">Действия</th>
                    </tr>
                    </thead>
                    <tbody id="buttonTable">
                    @foreach($data['buttons']['items'] as $button)
                        <tr id="{{ $button['row'] }}">
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $button['title'] }}</td>
                            <td>{{ $button['typeName'] }}</td>
                            <td>{{ $button['argument'] }}</td>
                            <td>{{ $button['deepLink'] ? 'Да' : 'Нет' }}</td>
                            <td>{{ $button['row']  }}</td>
                            <td>{{ $button['column']  }}</td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm deleteItemBtn" data-item-id="{{ $loop->iteration }}">Удалить</button>
                                <button type="button" class="btn btn-info btn-sm editItemBtn" data-item-id="{{ $loop->iteration }}">Редактировать</button>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mb-3">
                <br>
                <h4>Эти настройки касаются только клавиатурных кнопок</h4>
                <div class="form-check">
                    <input class="form-check-input" id="checkboxAutoResizeKeyboard" type="checkbox" @checked($data['resizeKeyboard'])>
                    <label class="form-check-label" for="checkboxAutoResizeKeyboard">Подстраивать размер кнопок под интерфейс</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" id="checkboxOneTimeKeyboard" type="checkbox" @checked($data['oneTimeKeyboard'])>
                    <label class="form-check-label" for="checkboxOneTimeKeyboard">Скрывать клавиатуру после использования</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" id="checkboxPersistentKeyboard" type="checkbox" @checked($data['persistentKeyboard'])>
                    <label class="form-check-label" for="checkboxPersistentKeyboard">Всегда показывать клавиатуру</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" id="checkboxIsRemoveKeyboard" type="checkbox" @checked($data['isRemoveKeyboard'])>
                    <label class="form-check-label" for="checkboxIsRemoveKeyboard">Удалить клавиатуру ( само сообщение должно быть без кнопок)</label>
                </div>
                <br>
            </div>

            <div class="mb-3">
                <label class="form-label" for="buttonTitle">Надпись на кнопке</label>
                <input type="text" class="form-control" id="buttonTitle">
            </div>
            <div class="mb-3">
                <label for="buttonType">Тип кнопки</label>
                <select class="form-control" id="buttonType" name="buttonType" required>
                    @foreach($data['buttons']['types'] as $buttonType)
                        <option value="{{ $buttonType['id'] }}">{{ $buttonType['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="buttonRow">Строка</label>
                <input type="number" class="form-control" id="buttonRow">
            </div>
            <div class="mb-3">
                <label class="form-label" for="buttonColumn">Колонка</label>
                <input type="number" class="form-control" id="buttonColumn">
            </div>
            <div class="mb-3" id="buttonArgBlock">
                <input type="hidden" class="form-control" id="buttonNumber" name="name">
                <label class="form-label" for="buttonArg">Ссылка</label>
                <input type="text" class="form-control" id="buttonArg">
            </div>
            <div class="mb-3" id="inputShareLink" style="display: none">
                <input type="hidden" class="form-control" id="buttonNumber" name="name">
                <label class="form-label" for="buttonShareLink">Ссылка для кнопки поделиться</label>
                <input type="text" class="form-control" id="buttonShareLink">
            </div>
            <div class="mb-3" id="inputShareText" style="display: none">
                <input type="hidden" class="form-control" id="buttonNumber" name="name">
                <label class="form-label" for="buttonShareLink">Текст для кнопки поделиться</label>
                <textarea class="form-control" id="buttonShareText" rows="3" maxlength="1000"></textarea>
            </div>
            <div class="form-check" id="checkboxDeepLink">
                <input class="form-check-input" id="inputDeepLink" type="checkbox">
                <label class="form-check-label" for="inputDeepLink">Персонализировать ссылку</label>
            </div>
            <div class="form-check" id="checkBoxShareReferralLink" style="display: none">
                <input class="form-check-input" id="inputShareReferralLink" type="checkbox">
                <label class="form-check-label" for="inputShareReferralLink">Использовать персональную реферальную ссылку</label>
            </div>
            <div class="mb-3">
                <button type="submit" id="addBtn" class="btn btn-primary mt-3">Добавить кнопку</button>
                <button type="submit" id="updateBtn" class="btn btn-primary mt-3" style="display: none">Обновить кнопку</button>
            </div>
        </div>

        <div class="mb-3" style="margin-bottom: 100px">
            <button type="submit" id="saveBtn" class="btn btn-primary mt-3">Сохранить сообщение</button>
        </div>
        <br><br>

        <div class="modal fade brokeLinkModal" tabindex="-1" role="dialog" aria-labelledby="replaceLink" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" >Внимание!</h5>
                        <button type="button" class="close editItem" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class="closeBrokeLinkModal">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <span><b>Сообщение обновленно</b>, но в одной из кнопок есть неработающая ссылка!</span>
                            <span>Из-за этого сообщение не будет отправлено</span>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary closeBrokeLinkModal" data-dismiss="modal">Закрыть</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let isText = {{ is_null($data['text']['id']) ? 0 : 1 }};
            let isMedia = {{ is_null($data['media']['id']) ? 0 : 1}};
            let isMediaGroup = {{ empty($data['mediaGroup']['files']) ? 0 : 1 }};
            let hasButtons = {{ empty($data['buttons']['items']) ? 0 : 1 }};

            let buttons = @json($data['buttons']['items']);
            let mediaGroup = @json($data['mediaGroup']);
            let media = @json($data['media']);

            const buttonTypes = @json($data['buttons']['types']);
            const buttonCallback = 1;
            const buttonShare = 5;
            const buttonShareReferralLink = 6;

            $('#labelMessageText').text('Текст сообщения (' + $('#messageText').val().length + ' из 4090)');
            $('#labelMediaCaption').text('Текст сообщения (' + $('#mediaTitle').val().length + ' из 1000)');
            $('#labelMediaGroup').text('Текст сообщения (' + $('#mediaGroupTitle').val().length + ' из 1000)');

            initializeTableButtons();

            $('#inlineRadio1').on('change', function() {
                const messageBlock = $('#messageBlock');
                if ($(this).is(':checked')) {
                    isText = true;
                    messageBlock.removeClass('d-none');
                } else {
                    messageBlock.addClass('d-none');
                }
                const textarea = $('#messageText');

                if (isMedia) {
                    isMedia = false;
                    const messageMedia = $('#messageMedia');
                    messageMedia.addClass('d-none');
                    textarea.val($('#mediaTitle').val());
                }

                if (isMediaGroup) {
                    isMediaGroup = false;
                    const messageMediaGroup = $('#messageMediaGroup');
                    messageMediaGroup.addClass('d-none');
                    textarea.val($('#mediaGroupTitle').val());
                }

                $('#labelMessageText').text('Текст сообщения (' + $('#messageText').val().length + ' из 4090)');

                if (!hasButtons) {
                    const messageButton = $('#messageButton');
                    messageButton.addClass('d-none');
                }
            });

            $('#inlineRadio2').on('change', function() {
                const messageMedia = $('#messageMedia');
                if ($(this).is(':checked')) {
                    isMedia = true;
                    messageMedia.removeClass('d-none');
                } else {
                    messageMedia.addClass('d-none');
                }
                const textarea = $('#mediaTitle');

                if (isText) {
                    isText = false;
                    const messageBlock = $('#messageBlock');
                    messageBlock.addClass('d-none');
                    textarea.val($('#messageText').val());
                }

                if (isMediaGroup) {
                    isMediaGroup = false;
                    const messageMediaGroup = $('#messageMediaGroup');
                    messageMediaGroup.addClass('d-none');
                    textarea.val($('#mediaGroupTitle').val());
                }

                $('#labelMediaCaption').text('Текст сообщения (' + $('#mediaTitle').val().length + ' из 1000)');

                if (!hasButtons) {
                    const messageButton = $('#messageButton');
                    messageButton.addClass('d-none');
                }
            });

            $('#inlineRadio3').on('change', function() {
                const messageMediaGroup = $('#messageMediaGroup');
                if ($(this).is(':checked')) {
                    isMediaGroup = true;
                    messageMediaGroup.removeClass('d-none');
                } else {
                    messageMediaGroup.addClass('d-none');
                }
                const textarea = $('#mediaGroupTitle');

                if (isText) {
                    isText = false;
                    const messageBlock = $('#messageBlock');
                    messageBlock.addClass('d-none');
                    textarea.val($('#messageText').val());
                }

                if (isMedia) {
                    isMedia = false;
                    const messageMedia = $('#messageMedia');
                    messageMedia.addClass('d-none');
                    textarea.val($('#mediaTitle').val());
                }

                $('#labelMediaGroup').text('Текст сообщения (' + $('#mediaGroupTitle').val().length + ' из 1000)');

                if (!hasButtons) {
                    const messageButton = $('#messageButton');
                    messageButton.addClass('d-none');
                }
            });

            $('.addButton').on('change', function() {
                const messageButton = $('#messageButton');
                if ($(this).is(':checked')) {
                    messageButton.removeClass('d-none');
                    hasButtons = true;
                } else {
                    messageButton.addClass('d-none');
                    hasButtons = false;
                }
            });

            $('#addBtn').on('click', function () {
                const titleVal = $('#buttonTitle').val();
                const argumentButton = $('#buttonArg');
                const typeVal = parseInt($('#buttonType').val(), 10);
                const row = parseInt($('#buttonRow').val(), 10);
                const column = parseInt($('#buttonColumn').val(), 10);
                let typeName = '';
                const deepLink = $('#inputDeepLink');
                const inputShareLink = $('#buttonShareLink').val();
                const inputShareText = $('#buttonShareText').val();
                const checkBoxShareReferralLink = $('#inputShareReferralLink');


                buttonTypes.forEach(function (item) {
                    if (item.id === typeVal) {
                        typeName = item.name;
                    }
                })

                let arg = ''

                if (typeVal === 1) {
                    arg =  argumentButton.val()
                } else {
                    arg = titleVal
                }

                buttons.push({
                    id: null,
                    title: titleVal,
                    argument: arg,
                    type: typeVal,
                    typeName: typeName,
                    row: row,
                    column: column,
                    deepLink: deepLink.is(':checked'),
                    shareReferralLink: checkBoxShareReferralLink.is(':checked'),
                    shareLink: inputShareLink,
                    shareText: inputShareText,
                })

                renderTable();
                initializeTableButtons();
            })

            $("#uploadButton").click(function() {
                const file = $("#fileInput")[0].files[0];
                if (file !== undefined) {
                    mediaGroup.files.push({
                        id: null,
                        link: '',
                        type: '',
                        file: file,
                        filename: file.name,
                    })
                    $("#fileList").append("<a href='#' class='list-group-item'>" + file.name + "</a>");
                }
            });

            $('#saveBtn').on('click', function () {
                const data = new FormData();
                data.append('_token', $('meta[name="csrf-token"]').attr('content'));
                data.append('name', $("#inputName").val());
                data.append('is_protected_content', $('#protectedContent').is(':checked'))
                data.append('is_resize_keyboard', $('#checkboxAutoResizeKeyboard').is(':checked'))
                data.append('is_one_time_keyboard', $('#checkboxOneTimeKeyboard').is(':checked'))
                data.append('is_persistent_keyboard', $('#checkboxPersistentKeyboard').is(':checked'))
                data.append('is_remove_keyboard', $('#checkboxIsRemoveKeyboard').is(':checked'))

                if (isText) {
                    data.append('text[id]', $('#messageTextId').val());
                    data.append('text[content]', $('#messageText').val());
                    data.append('text[type]', parseInt($('#inputMessageTextType').val(), 10));
                    data.append('text[web_page_preview]', $('#webPagePreview').is(':checked'))
                }

                if (isMedia) {
                    const fileInput = $('#mediaFile');

                    if (fileInput[0].files.length !== 0) {
                        data.append('media[file]', fileInput[0].files[0])
                    }

                    data.append('media[id]', media.id)
                    data.append('media[filetype]', $('#inputMessageMediaType').val())
                    data.append('media[caption]', $('#mediaTitle').val())
                }

                if (isMediaGroup && mediaGroup.files.length > 0) {
                    data.append('media_group[caption]', $('#mediaGroupTitle').val());

                    mediaGroup.files.forEach(function (item, index) {
                        data.append('media_group[files][' + index + '][id]', item.id)
                        if (item.file !== undefined) {
                            data.append('media_group[files][' + index + '][file]', item.file)
                        } else {
                            data.append('media_group[files][' + index + '][link]', item.link)
                        }
                    });
                }

                if (buttons.length > 0 && hasButtons) {
                    buttons.forEach((item, index) => {
                        data.append('buttons[' + index + '][id]', item.id)
                        data.append('buttons[' + index + '][title]', item.title)
                        data.append('buttons[' + index + '][type]', parseInt(item.type, 10))
                        data.append('buttons[' + index + '][argument]', item.argument)
                        data.append('buttons[' + index + '][row]', item.row)
                        data.append('buttons[' + index + '][column]', item.column)
                        data.append('buttons[' + index + '][deepLink]', item.deepLink);
                        data.append('buttons[' + index + '][shareReferralLink]', item.shareReferralLink);
                        data.append('buttons[' + index + '][shareLink]', item.shareLink);
                        data.append('buttons[' + index + '][shareText]', item.shareText);
                    })
                }

                fetch('/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $stepId }}/message/{{ $messageId }}', {
                    method: 'POST',
                    body: data
                })
                    .then(response => {
                        if (response.ok) {
                            response.json().then(data => {
                                if (data.brokeButtonUrl) {
                                    $('.brokeLinkModal').modal('show');
                                } else {
                                    location.reload();
                                }
                            })
                        } else {
                            console.error('Ошибка при обновлении данных');
                        }
                    })
                    .catch(error => {
                        console.error('Ошибка при обновлении данных:', error);
                    });
            });

            $('.editItemBtn').on('click', function (e) {
                editButton(this);
            })

            $('#updateBtn').on('click', function (e) {
                const numberButton = parseInt($('#buttonNumber').val(), 10);

                buttons.forEach((item, index) => {
                    if (index === numberButton) {
                        const title = $('#buttonTitle');
                        const type = $('#buttonType');
                        const arg = $('#buttonArg');
                        const deepLink = $('#inputDeepLink');
                        const row = $('#buttonRow');
                        const column = $('#buttonColumn');
                        const shareReferralLink = $('#inputShareReferralLink');
                        const shareLink = $('#buttonShareLink');
                        const shareText = $('#buttonShareText');

                        item.title = title.val();
                        item.type = parseInt(type.val(), 10);

                        buttonTypes.forEach((button, index) => {
                            if (button.id === item.type) {
                                item.typeName = button.name
                            }
                        })

                        item.deepLink = deepLink.is(':checked');
                        item.row = row.val();
                        item.column = column.val();
                        item.shareReferralLink = shareReferralLink.is(':checked');
                        item.shareLink = shareLink.val();
                        item.shareText = shareText.val();

                        if (item.type === 1) {
                            item.argument = arg.val();
                        } else {
                            item.argument = title.val();
                        }

                        title.val('');
                        type.val('');
                        arg.val('');
                        deepLink.prop('checked', false);
                        row.val('');
                        column.val('');

                        $('#addBtn').show();
                        $('#updateBtn').hide();
                        $('#buttonArgBlock').show();

                        renderTable();
                        initializeTableButtons();
                    }
                })
            });

            $('.deleteItemBtn').on('click', function(e) {
                deleteButton(e, this);
            });

            $('.deleteItemMediaBtn').on('click', function(e) {
                e.preventDefault();

                // Get bot ID from data attribute
                const itemIterator = $(this).data('item-id');
                const formData = $('meta[name="csrf-token"]').attr('content');

                if (itemIterator - 1 < mediaGroup.files.length) {
                    const media = mediaGroup.files[itemIterator - 1];

                    if (media.id !== null) {
                        $.ajax({
                            url: '/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $stepId }}/message/{{ $messageId }}/file/' + media.id,
                            type: 'DELETE',
                            data: {
                                '_token': formData
                            },
                            headers: {
                                'X-CSRF-TOKEN': formData
                            },
                            success: function(response) {
                                location.reload();
                            },
                            error: function(xhr, status, error) {
                            }
                        });
                    }

                    mediaGroup.files.slice(itemIterator - 1, 1)
                }
            });

            $('#buttonType').on('change', function() {
                const selectedValue = parseInt($(this).val(), 10);
                const buttonArgInput = $('#buttonArgBlock');
                const inputDeepLink = $('#checkboxDeepLink');
                const inputShareLink = $('#inputShareLink');
                const inputShareText = $('#inputShareText');
                const checkBoxShareReferralLink = $('#checkBoxShareReferralLink');

                if (selectedValue === buttonCallback) {
                    buttonArgInput.show();
                    inputDeepLink.show()
                } else {
                    buttonArgInput.hide();
                    inputDeepLink.hide()
                }

                if (selectedValue === buttonShare || selectedValue === buttonShareReferralLink) {
                    inputShareLink.show();
                    inputShareText.show();
                } else {
                    inputShareLink.hide();
                    inputShareText.hide();
                }

                if (selectedValue === buttonShareReferralLink) {
                    checkBoxShareReferralLink.show()
                    inputShareLink.hide();
                } else {
                    checkBoxShareReferralLink.hide()
                }
            });

            $('#messageText').on('change', function (e) {
                $('#labelMessageText').text('Текст сообщения (' + $(this).val().length + ' из 4090)');
            })

            $('#mediaTitle').on('change', function (e) {
                $('#labelMediaCaption').text('Текст сообщения (' + $(this).val().length + ' из 1000)');
            })

            $('#mediaGroupTitle').on('change', function (e) {
                $('#labelMediaGroup').text('Текст сообщения (' + $(this).val().length + ' из 1000)');
            })

            $('.closeBrokeLinkModal').on('click', function () {
                $('.brokeLinkModal').modal('hide');
            })

            function editButton(button) {
                const numberButton = parseInt($(button).data('item-id'), 10) - 1;

                buttons.forEach((item, index) => {
                    if (index === numberButton) {
                        $('#buttonNumber').val(numberButton);
                        $('#buttonTitle').val(item.title);
                        $('#buttonType').val(item.type);
                        $('#buttonArg').val(item.argument);
                        $('#buttonRow').val(item.row);
                        $('#buttonColumn').val(item.column);
                        $('#inputDeepLink').prop('checked', item.deepLink);
                        $('#inputShareReferralLink').prop('checked', item.shareReferralLink);
                        $('#buttonShareText').val(item.shareText);
                        $('#buttonShareLink').val(item.shareLink);

                        $('#addBtn').hide();
                        $('#updateBtn').show();

                        const buttonArgInput = $('#buttonArgBlock');
                        const inputDeepLink = $('#checkboxDeepLink');
                        const inputShareLink = $('#inputShareLink');
                        const inputShareText = $('#inputShareText');
                        const checkBoxShareReferralLink = $('#checkBoxShareReferralLink');

                        if (item.type === buttonCallback) {
                            buttonArgInput.show();
                            inputDeepLink.show()
                        } else {
                            buttonArgInput.hide();
                            inputDeepLink.hide()
                        }

                        if (item.type === buttonShare || item.type === buttonShareReferralLink) {
                            inputShareLink.show();
                            inputShareText.show();
                        } else {
                            inputShareLink.hide();
                            inputShareText.hide();
                        }

                        if (item.type === buttonShareReferralLink) {
                            checkBoxShareReferralLink.show()
                            inputShareLink.hide();
                        } else {
                            checkBoxShareReferralLink.hide()
                        }
                    }
                })
            }

            function deleteButton(e, button) {
                e.preventDefault();
                const itemIterator = $(button).data('item-id');

                if (itemIterator - 1 < buttons.length) {
                    const button = buttons[itemIterator - 1];

                    if (button.id !== null) {
                        const formData = $('meta[name="csrf-token"]').attr('content');

                        $.ajax({
                            url: '/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $stepId }}/message/{{ $messageId }}/button/' + button.id,
                            type: 'DELETE',
                            data: {
                                '_token': formData
                            },
                            headers: {
                                'X-CSRF-TOKEN': formData
                            },
                            success: function(response) {
                                buttons.splice(itemIterator -1 , 1)
                                renderTable();
                                initializeTableButtons();
                            },
                            error: function(xhr, status, error) {
                                console.log(error)
                            }
                        });
                    } else {
                        buttons.splice(itemIterator -1 , 1)
                        renderTable();
                        initializeTableButtons();
                    }
                }
            }

            function renderTable() {
                const $table = $('table[data-reorderable-rows="true"]');
                $table.find('tbody tr').remove();
                $.each(buttons, function(index, data) {
                    const $row = $(createTableRow(data, index));
                    $table.find('tbody').append($row);

                });
                $table.trigger('update');
                $table.find('.deleteItemBtn').click(function(e) {
                    deleteButton(e, this)
                });
                $table.find('.editItemBtn').click(function() {
                    editButton(this)
                });
            }

            function initializeTableButtons() {
                $(".table").tableDnD({
                    onDrop: function(table, row) {
                        let rows = table.tBodies[0].rows;
                        let changeRows = [];

                        for (let i = 0; i < rows.length; i++) {
                            const numberRowAttribute = parseInt(rows[i].getAttribute('id'), 10);

                            for (let j = 0; j < buttons.length; j++) {
                               if (
                                   numberRowAttribute === buttons[j].row &&
                                   !changeRows.some(item => item.hasOwnProperty('number') && item.number === numberRowAttribute)
                               ) {
                                   buttons[j].row = i;
                                   changeRows.push({
                                       number: numberRowAttribute
                                   });
                               }
                            }
                        }

                        buttons.sort(function (a, b) {
                            return a.row - b.row
                        });

                        renderTable();
                        initializeTableButtons();
                    }
                });
            }

            function createTableRow(data, index) {
                return `
                <tr id="${data.row}">
                  <th scope="row">${index + 1}</th>
                  <td>${data.title}</td>
                  <td>${data.typeName}</td>
                  <td>${data.argument}</td>
                  <td>${data.deepLink ? 'Да' : 'Нет'}</td>
                  <td>${data.row}</td>
                  <td>${data.column}</td>
                  <td>
                    <button type="button" class="btn btn-danger btn-sm deleteItemBtn" data-item-id="${index + 1}">Удалить</button>
                    <button type="button" class="btn btn-info btn-sm editItemBtn" data-item-id="${index + 1}">Редактировать</button>
                </td>
                </tr>
              `;
            }
        });
    </script>
@endsection
