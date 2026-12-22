<div class="row">
    <div class="next-prev-imgs">
        @foreach($nextImages as $image)
        <div class="col-md-2 col-sm-3 col-xs-ls-25">
            <a class="thumbnail" href="/v/{{{ $image->id }}}">
                <img class="img-responsive" src="/thumb/{{{ $image->folder }}}/{{{ $image->id }}}.{{{ $image->file_extn }}}" alt="{{{ $image->file_name }}}">
            </a>
        </div>
        @endforeach
        <div class="visible-xs visible-sm clearfix"></div>
        <div class="col-md-2 col-sm-3 col-xs-ls-25">
            <a class="thumbnail current-img" href="/v/{{{ $imageInfo->id }}}">
                <img class="img-responsive" src="/thumb/{{{ $imageInfo->folder }}}/{{{ $imageInfo->id }}}.{{{ $imageInfo->file_extn }}}" alt="{{{ $imageInfo->file_name }}}">
            </a>
        </div>
        <div class="visible-xs visible-sm clearfix"></div>
        @foreach($prevImages as $image)
        <div class="col-md-2 col-sm-3 col-xs-ls-25">
            <a class="thumbnail" href="/v/{{{ $image->id }}}">
                <img class="img-responsive" src="/thumb/{{{ $image->folder }}}/{{{ $image->id }}}.{{{ $image->file_extn }}}" alt="{{{ $image->file_name }}}">
            </a>
        </div>
        @endforeach
    </div>
    <script>
    $(".next-prev-imgs div").eq(0).addClass("col-md-offset-{{{ $offsetNeeded }}}");
    </script>
</div>