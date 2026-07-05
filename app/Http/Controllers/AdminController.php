<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Comment;
use App\Models\Contact;
use App\Models\User;
use App\Models\Setting;
use App\Models\PageView;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // 1. Dashboard Landing
    public function dashboard()
    {
        $postsCount = Post::count();
        $categoriesCount = Category::count();
        $tagsCount = Tag::count();
        $pendingCommentsCount = Comment::where('approved', false)->count();
        $contactsCount = Contact::count();
        $usersCount = User::count();
        $totalViews = PageView::count();
        $todayViews = PageView::whereDate('created_at', today())->count();
        $weekViews = PageView::where('created_at', '>=', now()->subDays(7))->count();
        $monthViews = PageView::where('created_at', '>=', now()->subDays(30))->count();
        $uniqueIps = PageView::distinct('ip_address')->count('ip_address');
        $topPages = PageView::select('path', DB::raw('COUNT(*) as total'))
            ->groupBy('path')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        $latestContacts = Contact::latest()->take(5)->get();
        $latestComments = Comment::with('post')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'postsCount', 'categoriesCount', 'tagsCount', 
            'pendingCommentsCount', 'contactsCount', 
            'latestContacts', 'latestComments',
            'usersCount', 'totalViews', 'todayViews', 'weekViews', 'monthViews', 'uniqueIps', 'topPages'
        ));
    }

    // 2. Posts CRUD
    public function postsIndex()
    {
        $posts = Post::with('category')->latest()->get();
        return view('admin.posts.index', compact('posts'));
    }

    public function postsCreate()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.posts.create', compact('categories', 'tags'));
    }

    public function postsStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'summary' => 'required|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|url',
            'date' => 'required|date',
            'read_time' => 'required|string|max:50',
            'author' => 'required|string|max:100',
        ]);

        $slug = Str::slug($request->title);
        // Ensure slug uniqueness
        $count = Post::where('slug', 'like', $slug . '%')->count();
        if ($count > 0) {
            $slug = $slug . '-' . ($count + 1);
        }

        $post = Post::create([
            'title' => $request->title,
            'slug' => $slug,
            'category_id' => $request->category_id,
            'summary' => $request->summary,
            'content' => $request->content,
            'image' => $request->image ?? 'https://images.unsplash.com/photo-1547082299-de196ea013d6?auto=format&fit=crop&w=800&q=80',
            'date' => $request->date,
            'read_time' => $request->read_time,
            'author' => $request->author,
            'featured' => $request->boolean('featured'),
        ]);

        if ($request->has('tags')) {
            $post->tags()->sync($request->tags);
        }

        return redirect()->route('admin.posts.index')->with('success', 'Đăng bài viết mới thành công!');
    }

    public function postsEdit($id)
    {
        $post = Post::findOrFail($id);
        $categories = Category::all();
        $tags = Tag::all();
        $postTagIds = $post->tags->pluck('id')->toArray();

        return view('admin.posts.edit', compact('post', 'categories', 'tags', 'postTagIds'));
    }

    public function postsUpdate(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'summary' => 'required|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|url',
            'date' => 'required|date',
            'read_time' => 'required|string|max:50',
            'author' => 'required|string|max:100',
        ]);

        // Keep existing slug or update if title changed
        $slug = $post->slug;
        if ($post->title !== $request->title) {
            $slug = Str::slug($request->title);
            $count = Post::where('slug', 'like', $slug . '%')->where('id', '!=', $id)->count();
            if ($count > 0) {
                $slug = $slug . '-' . ($count + 1);
            }
        }

        $post->update([
            'title' => $request->title,
            'slug' => $slug,
            'category_id' => $request->category_id,
            'summary' => $request->summary,
            'content' => $request->content,
            'image' => $request->image ?? $post->image,
            'date' => $request->date,
            'read_time' => $request->read_time,
            'author' => $request->author,
            'featured' => $request->boolean('featured'),
        ]);

        if ($request->has('tags')) {
            $post->tags()->sync($request->tags);
        } else {
            $post->tags()->detach();
        }

        return redirect()->route('admin.posts.index')->with('success', 'Cập nhật bài viết thành công!');
    }

    public function postsDestroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Xóa bài viết thành công!');
    }

    // 3. Categories CRUD
    public function categoriesIndex()
    {
        $categories = Category::withCount('posts')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function categoriesStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:250',
            'color' => 'nullable|string|max:100',
            'raw_color' => 'nullable|string|max:50',
        ]);

        $slug = Str::slug($request->name);

        Category::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'color' => $request->color ?? 'bg-peach-100 text-peach-700 dark:bg-peach-900/30 dark:text-peach-300',
            'raw_color' => $request->raw_color ?? '#FDBA74',
            'icon' => 'coffee',
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Tạo chuyên mục mới thành công!');
    }

    public function categoriesDestroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Xóa chuyên mục thành công!');
    }

    // 4. Tags CRUD
    public function tagsIndex()
    {
        $tags = Tag::all();
        return view('admin.tags.index', compact('tags'));
    }

    public function tagsStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        Tag::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'size' => 'text-xs',
        ]);

        return redirect()->route('admin.tags.index')->with('success', 'Tạo tag mới thành công!');
    }

    public function tagsDestroy($id)
    {
        $tag = Tag::findOrFail($id);
        $tag->delete();
        return redirect()->route('admin.tags.index')->with('success', 'Xóa tag thành công!');
    }

    // 5. Comments Moderation
    public function commentsIndex()
    {
        $comments = Comment::with('post')->latest()->get();
        return view('admin.comments.index', compact('comments'));
    }

    public function commentsApprove($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->update(['approved' => true]);
        return redirect()->route('admin.comments.index')->with('success', 'Duyệt bình luận thành công!');
    }

    public function commentsDestroy($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();
        return redirect()->route('admin.comments.index')->with('success', 'Xóa bình luận thành công!');
    }

    // 6. Contacts Viewer
    public function contactsIndex()
    {
        $contacts = Contact::latest()->get();
        return view('admin.contacts.index', compact('contacts'));
    }

    public function contactsDestroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();
        return redirect()->route('admin.contacts.index')->with('success', 'Xóa thư liên hệ thành công!');
    }

    // 7. Website Settings
    public function settingsIndex()
    {
        $settings = [
            'site_name' => Setting::get('site_name', 'Hana Chan'),
            'site_title' => Setting::get('site_title', "Hana Chan's Cozy Space"),
            'site_description' => Setting::get('site_description', 'Góc nhỏ bình yên kể về đời sống, anime và lập trình của Hana.'),
            'author_name' => Setting::get('author_name', 'Hana Chan'),
            'mascot_image' => Setting::get('mascot_image', ''),
            'linkedin_url' => Setting::get('linkedin_url', ''),
            'ga4_measurement_id' => Setting::get('ga4_measurement_id', ''),
            'gtm_id' => Setting::get('gtm_id', ''),
            'meta_verification' => Setting::get('meta_verification', ''),
            'footer_credit' => Setting::get('footer_credit', ''),
            'home_sticky_note' => Setting::get('home_sticky_note', ''),
            'home_featured_title' => Setting::get('home_featured_title', ''),
            'home_featured_subtitle' => Setting::get('home_featured_subtitle', ''),
            'enable_comments' => Setting::get('enable_comments', '1'),
            'diary_rings_count' => Setting::get('diary_rings_count', '5'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function settingsUpdate(Request $request)
    {
        $keys = [
            'site_name', 'site_title', 'site_description', 'author_name',
            'mascot_image', 'linkedin_url', 'ga4_measurement_id', 'gtm_id', 'meta_verification', 'footer_credit', 'home_sticky_note',
            'home_featured_title', 'home_featured_subtitle', 'enable_comments',
            'diary_rings_count'
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->input($key));
            } else {
                if ($key === 'enable_comments') {
                    Setting::set($key, '0');
                }
            }
        }

        return redirect()->route('admin.settings.index')->with('success', 'Cập nhật cấu hình website thành công!');
    }

    // 8. Analytics Dashboard
    public function analytics()
    {
        // Views per day — last 30 days (MySQL DATE_FORMAT)
        $viewsPerDay = PageView::select(
            DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d') as date"),
            DB::raw('COUNT(*) as total')
        )
        ->where('created_at', '>=', now()->subDays(29)->startOfDay())
        ->groupBy('date')
        ->orderBy('date')
        ->get()
        ->keyBy('date');

        $dailyLabels = [];
        $dailyData   = [];
        for ($i = 29; $i >= 0; $i--) {
            $d = now()->subDays($i)->format('Y-m-d');
            $dailyLabels[] = now()->subDays($i)->format('d/m');
            $dailyData[]   = $viewsPerDay->get($d)?->total ?? 0;
        }

        // Views per hour today
        $viewsPerHour = PageView::select(
            DB::raw("DATE_FORMAT(created_at, '%H') as hour"),
            DB::raw('COUNT(*) as total')
        )
        ->whereDate('created_at', today())
        ->groupBy('hour')
        ->orderBy('hour')
        ->get()
        ->keyBy('hour');

        $hourLabels = [];
        $hourData   = [];
        for ($h = 0; $h < 24; $h++) {
            $hourLabels[] = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
            $hourData[]   = $viewsPerHour->get(str_pad($h, 2, '0', STR_PAD_LEFT))?->total ?? 0;
        }

        // Device distribution
        $deviceStats = PageView::select('device', DB::raw('COUNT(*) as total'))
            ->groupBy('device')
            ->get();

        // Browser distribution
        $browserStats = PageView::select('browser', DB::raw('COUNT(*) as total'))
            ->groupBy('browser')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        // Top pages
        $topPages = PageView::select('path', DB::raw('COUNT(*) as total'))
            ->groupBy('path')
            ->orderByDesc('total')
            ->take(10)
            ->get();

        // Top referers
        $topReferers = PageView::select('referer', DB::raw('COUNT(*) as total'))
            ->whereNotNull('referer')
            ->where('referer', '!=', '')
            ->groupBy('referer')
            ->orderByDesc('total')
            ->take(8)
            ->get();

        // Summary stats
        $totalViews   = PageView::count();
        $todayViews   = PageView::whereDate('created_at', today())->count();
        $weekViews    = PageView::where('created_at', '>=', now()->subDays(7))->count();
        $monthViews   = PageView::where('created_at', '>=', now()->subDays(30))->count();
        $uniqueIps    = PageView::distinct('ip_address')->count('ip_address');

        return view('admin.analytics', compact(
            'dailyLabels', 'dailyData',
            'hourLabels', 'hourData',
            'deviceStats', 'browserStats',
            'topPages', 'topReferers',
            'totalViews', 'todayViews', 'weekViews', 'monthViews', 'uniqueIps'
        ));
    }
}

