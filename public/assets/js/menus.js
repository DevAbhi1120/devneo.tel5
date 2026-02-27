/*!
 * SmartMenus more option - November 9, 2016
 * http://www.smartmenus.org/
 */

(function($) {

  $.SmartMenus.prototype.old_init = $.SmartMenus.prototype.init;
  $.SmartMenus.prototype.init = function(refresh) {
    if (!refresh && !this.$root.hasClass('sm-vertical')) {
      var $originalItems = this.$root.children('li'),
        $moreSub = this.$root.clone().removeAttr('id').removeAttr('class').addClass('dropdown-menu'),
        $moreSubItems = $moreSub.children('li'),
        $moreItem = $('<li><a href="#">MORE <span class="caret"></span></a></li>').append($moreSub).appendTo(this.$root),
        self = this,
        vieportW,
        hiddenItems = [],
        hiddenMoreItems = [];
    }

    this.old_init(refresh);

    if (!refresh && !this.$root.hasClass('sm-vertical')) {
      function handleResize(force) {
        var curWidth = $(window).width();
        if (vieportW !== curWidth || force) {
          // hide More item
          $moreItem.detach();

          // show all main menu items
          $.each(hiddenItems, function() {
            $(this).appendTo(self.$root);
          });
          hiddenItems = [];

          // show all More sub items
          $.each(hiddenMoreItems, function() {
            $(this).prependTo($moreSub);
          });
          hiddenMoreItems = [];

          // if in desktop view and the last item is wrapped
          if (!self.$root.hasClass('sm-vertical') && (/^(left|right)$/.test(self.$firstLink.parent().css('float')) || self.$firstLink.parent().css('display') == 'table-cell') && $originalItems.eq(-1)[0].offsetTop != $originalItems.eq(0)[0].offsetTop) {
            // show More item
            $moreItem.appendTo(self.$root);

            // while the More item is wrapped
            while ($moreItem[0].offsetTop != $originalItems.eq(0)[0].offsetTop) {
              hiddenItems.unshift($moreItem.prev('li').detach());
            };

            // hide proper More sub items
            $moreSubItems.slice(0, $moreSubItems.length - hiddenItems.length).each(function() {
              hiddenMoreItems.unshift($(this).detach());
            });
          }

          // save new viewport width
          vieportW = curWidth;
        }
      }
      handleResize();

      $(window).bind({
        'load.smartmenus': function() {
          handleResize(true);
        },
        'resize.smartmenus': handleResize
      });
    }
  };

  // Fix isCollapsible method
  $.SmartMenus.prototype.isCollapsible = function() {
    return this.$root.find('ul').eq(0).css('position') == 'static';
  };

})(jQuery);



// SmartMenus init
$(function() {
  $('#main-menu').smartmenus({
	mainMenuSubOffsetX: 1,
	mainMenuSubOffsetY: -0,
    subMenusSubOffsetX: 1,
    subMenusSubOffsetY: -0
  });
});


// Show Notifications
$(function() {
    $.ajax({
        type: 'GET',
        url: getNotificationsRoute,
        success: function (data) {
            var unreadNotifications = data.filter(function (notification) {
                return notification.is_read=="0";
            });
            $('#notificationCount').text(unreadNotifications.length);
            var notificationList = $('#notificationList');
            if(data.length > 0 ){
                notificationList.empty();
                data.forEach(function (notification) {
                    notificationList.append('<li><a href="#"><div class="notification-item"><div class="notification-content"><div class="notification-title">' + notification.title + '</div><div class="notification-description">'+  notification.description +'</div></div></div></a></li>');
                });
            }else{
                notificationList.append('<ul class="menu sm-scrol"><li style="text-align: center;"><span><strong>No Notifications</strong></span></li></ul>');
            }
        },
        error: function (error) {
            console.error('Error fetching notifications: ', error);
        }
    });

    $('#markAsRead').click(function(){
        $.ajax({
            type: 'GET',
            url: markAsReadRoute,
            success: function (data) {
                $('#notificationCount').text(data );
            }
        })
    });

    $('#clearAll').click(function(){
        $.ajax({
            type: 'GET',
            url: clearAllRoute,
            success: function (data) {
                $('#notificationCount').text(data);
                var notificationList = $('#notificationList');
                notificationList.empty();

            }
        })
    });


});
