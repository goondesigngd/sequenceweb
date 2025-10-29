function throwFromModalList($fieldnameto, $value) {
  if ($fieldnameto == '') {
    alert('Campo nao informado em throwFromModalList');
  }

  $('input[name="' + $fieldnameto + '"]').val($value);
}

function submit_form(_form_name) {
  $(_form_name).submit();
}

function openNewBrowserFromModalSeek($modal, $href) {
  $($modal).modal('toggle');

  var win = window.open($href, '_blank');
  win.focus();
}

var AjaxSender = {
  submit: function (
    _url,
    _selector_form,
    _callback_success,
    _timeout,
    _callback_errors,
    _callback_on_success,
    _callback_before_send
  ) {
    if (typeof _timeout == 'undefined' || _timeout == null) {
      _timeout = 3000;
    }

    $(_selector_form).on('submit', function (e) {
      e.preventDefault();
      var _data = new FormData(this);

      $.ajax({
        url: _url,
        type: 'POST',
        data: _data,
        contentType: false,
        processData: false,
        success: function (data) {
          if (typeof data.success === 'undefined') {
            alert(JSON.stringify(data));
            $('#alert_container').html('');
            return;
          }

          if (_callback_on_success != null) {
            _callback_on_success(data.msg);
          }

          if (data.success == true) {
            ShowMess.bs_alert(
              '#alert_container',
              data.msg,
              'Pronto ;)',
              function () {
                if (_callback_success != null) {
                  _callback_success(data.msg);
                }
              },
              _timeout
            );
          } else {
            ShowMess.bs_warning(
              '#alert_container',
              data.msg,
              'Ops :(',
              function () {
                if (_callback_errors != null) {
                  _callback_errors(data.msg);
                }
              },
              _timeout * 2
            );
          }

          $('.block-on-progresses').prop('disabled', false);
        },
        beforeSend: function () {
          Loading.show('#alert_container');
          $('.block-on-progresses').prop('disabled', true);
          // $('#loading').show();

          if (_callback_before_send != null) {
            _callback_before_send();
          }
        },
        complete: function () {
          $('.block-on-progresses').prop('disabled', false);
        },
        error: function (request, status, error) {
          alert(request.responseText);
          if (_callback_errors != null) {
            _callback_errors(request, status, error);
          }
        },
      });
    });
  },
  request_data: function (_url, _data, _callback_success, _timeout, _callback_errors) {
    if (typeof _timeout == 'undefined') {
      _timeout = 5000;
    }

    if (typeof _data == 'string') {
      _data = $(this).serialize() + '&id=' + _data;
    }

    $.ajax({
      url: _url,
      type: 'POST',
      data: _data,
      success: function (data) {
        if (typeof data.success === 'undefined') {
          alert(JSON.stringify(data));
          $('#alert_container').html('');
          return;
        }

        if (data.success == true) {
          if (_callback_success != null) {
            // alert(JSON.stringify(data.result));
            _callback_success(data);
          }
        } else {
          ShowMess.bs_warning(
            '#alert_container',
            data.msg,
            'Ops :(',
            function () {
              if (_callback__callback_errorssuccess != null) {
                _callback_errors(data.msg);
              }
            },
            _timeout * 2
          );
        }
      },
      error: function (request, status, error) {
        alert(request.responseText);
        if (_callback_errors != null) {
          _callback_errors(request, status, error);
        }
      },
    });
  },
  request_remove: function (_url, _data, _callback_success, _timeout, _callback_errors) {
    if (typeof _timeout == 'undefined') {
      _timeout = 5000;
    }

    if (confirm('Confirma exclusao deste registo?')) {
      $.ajax({
        url: _url,
        type: 'POST',
        data: $(this).serialize() + '&id=' + _data,
        success: function (data) {
          if (typeof data.success === 'undefined') {
            alert(JSON.stringify(data));
            $('#alert_container').html('');
            return;
          }

          if (data.success == true) {
            ShowMess.bs_alert(
              '#alert_container',
              data.msg,
              'Pronto ;)',
              function () {
                if (_callback_success != null) {
                  _callback_success(data.msg);
                }
              },
              _timeout
            );
          } else {
            ShowMess.bs_warning(
              '#alert_container',
              data.msg,
              'Ops :(',
              function () {
                if (_callback__callback_errorssuccess != null) {
                  _callback_errors(data.msg);
                }
              },
              _timeout * 2
            );
          }
        },
        error: function (request, status, error) {
          alert(request.responseText);
          if (_callback_errors != null) {
            _callback_errors(request, status, error);
          }
        },
      });
    } else {
      return;
    }
  },
  request: function (_url, _callback_success, _timeout, _callback_errors, _callback_beforeSend) {
    if (typeof _timeout == 'undefined') {
      _timeout = 5000;
    }

    $.ajax({
      url: _url,
      type: 'GET',
      success: function (data) {
        if (typeof data.success === 'undefined') {
          alert(JSON.stringify(data));
          $('#alert_container').html('');
          return;
        }

        if (data.success == true) {
          if (_callback_success != null) {
            // alert(JSON.stringify(data.result));
            _callback_success(data);
          }
        } else {
          ShowMess.bs_warning(
            '#alert_container',
            data.msg,
            'Ops :(',
            function () {
              if (_callback__callback_errorssuccess != null) {
                _callback_errors(data.msg);
              }
            },
            _timeout * 2
          );
        }
      },
      beforeSend: function (data) {
        if (_callback_beforeSend != null) {
          _callback_beforeSend(data);
        }
        // $('#loading').show();
      },
      error: function (request, status, error) {
        alert(request.responseText);
        if (_callback_errors != null) {
          _callback_errors(request, status, error);
        }
      },
    });
  },
  requestLoader: function (_url, _container, _callback_success, _timeout, _callback_errors) {
    AjaxSender.request(
      _url,
      function (data) {
        if (_callback_success == null) {
          $(_container).hide().html(data).fadeIn('slow');
        } else {
          _callback_success(data);
        }
      },
      _timeout,
      _callback_errors,
      function () {
        Loading.show(_container);
      }
    );
  },
};

var ShowMess = {
  bs_alert: function (container, message, title, callback, timeout) {
    var cls = 'alert-success';
    var html =
      '<div class="alert ' +
      cls +
      ' alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>';
    if (typeof title !== 'undefined' && title !== '') {
      html += '<h4>' + title + '</h4>';
    }
    html += '<span>' + message + '</span></div>';
    // $(container).html(html);
    $(container).hide().html(html).fadeIn('slow');

    $('.alert').on('closed.bs.alert', function () {
      $('.alert').hide('slow');

      if (callback != null) {
        callback();
      }
    });

    if (timeout || timeout === 0) {
      setTimeout(function () {
        $('.alert').fadeOut('slow', function () {
          $('.alert').alert('close');
        });
      }, timeout);
    }
  },
  bs_warning: function (container, message, title, callback, timeout) {
    var cls = 'alert-warning';
    var html =
      '<div class="alert ' +
      cls +
      ' alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>';
    if (typeof title !== 'undefined' && title !== '') {
      html += '<h4>' + title + '</h4>';
    }
    html += '<span>' + message + '</span></div>';
    // $(container).html(html);
    $(container).hide().html(html).fadeIn('slow');

    $('.alert').on('closed.bs.alert', function () {
      if (callback != null) {
        callback();
      }
    });

    if (timeout || timeout === 0) {
      setTimeout(function () {
        $('.alert').fadeOut('slow', function () {
          $('.alert').alert('close');
        });
      }, timeout);
    }
  },
  bs_danger: function (container, message, title, callback, timeout) {
    var cls = 'alert-danger';
    var html =
      '<div class="alert ' +
      cls +
      ' alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>';
    if (typeof title !== 'undefined' && title !== '') {
      html += '<h4>' + title + '</h4>';
    }
    html += '<span>' + message + '</span></div>';
    // $(container).html(html);
    $(container).hide().html(html).fadeIn('slow');
    $('.alert').on('closed.bs.alert', function () {
      if (callback != null) {
        callback();
      }
    });

    if (timeout || timeout === 0) {
      setTimeout(function () {
        $('.alert').fadeOut('slow', function () {
          $('.alert').alert('close');
        });
      }, timeout);
    }
  },
  bs_info: function (container, message, title, callback, timeout) {
    var cls = 'alert-info';
    var html =
      '<div class="alert ' +
      cls +
      ' alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>';
    if (typeof title !== 'undefined' && title !== '') {
      html += '<h4>' + title + '</h4>';
    }
    html += '<span>' + message + '</span></div>';
    // $(container).html(html);
    $(container).hide().html(html).fadeIn('slow');
    $('.alert').on('closed.bs.alert', function () {
      if (callback != null) {
        callback();
      }
    });

    if (timeout || timeout === 0) {
      setTimeout(function () {
        $('.alert').fadeOut('slow', function () {
          $('.alert').alert('close');
        });
      }, timeout);
    }
  },
};

// 'select[name="campochave"]'
function provider_select(_selector, _result, _text, _value, _set_value) {
  var option = null;

  for (i = 0; i < _result.length; i++) {
    $(_selector).append(new Option(_result[i][_text], _result[i][_value], false, _result[i][_value] == _set_value));
  }
}

// 'select[name="campochave"]'
function provider_table(_selector, _result, _header) {
  var _str_table = null;

  _str_table = '<thead><tr>';

  for (i = 0; i < _header.length; i++) {
    _str_table += '<th>' + _header[i].title + '</th>';
  }

  // alert(_selector);

  _str_table += '</thead></tr>';

  _str_table += '<tbody>';

  for (i = 0; i < _result.length; i++) {
    var _data = _result[i];
    //

    for (x = 0; x < _header.length; x++) {
      if (_header[x].render != null) {
        _str_table += '<td>' + _header[x].render + '</td>';
      } else {
        _str_table += '<td>' + _result[i][_header[x].field] + '</td>';
      }
    }

    _str_table += '</tr>';
  }

  _str_table += '</tbody>';
  // alert(_str_table);
  $(_selector).append(_str_table);
}

function get_prop(_array, _prop_name, _index) {
  _index = _index != null ? _index : 0;

  if (_array[_index] && _array[_index][_prop_name]) {
    return _array[_index][_prop_name];
  }
  return '';
}
