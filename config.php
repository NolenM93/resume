<?php
// Resume Configuration File
// Update this file with your actual resume information

return [
    'site_config' => [
        'title' => 'Nolen Millington - Entry-Level Software Developer',
        'description' => 'Entry-level software developer with expertise in C++, Flutter, and AI concepts',
        'keywords' => 'software developer, C++, Flutter, Firebase, Conway Game of Life, mobile development, AI',
        'author' => 'Nolen Millington',
        'favicon' => 'favicon.ico', // Add your favicon
        'analytics_id' => '', // Google Analytics ID if needed
    ],
    
    'personal_info' => [
        'name' => 'Nolen Millington',
        'title' => 'Entry-Level Software Developer',
        'email' => 'nolenmillington@gmail.com',
        'phone' => '(518) 681-0647',
        'location' => 'Warrensburg, NY',
        'linkedin' => 'linkedin.com/in/nolen-millington',
        'github' => 'github.com/NolenM93',
        'website' => '', // No website mentioned
        'profile_image' => 'images/profile.jpg' // Optional profile image
    ],
    
    'summary' => 'Hey there, I\'m Nolen, an up-and-coming software developer wrapping up my associate\'s degree and diving straight into a bachelor\'s in Computer Science with an AI twist. I get a kick out of crafting code that feels dynamic and fun, like simulating quirky cellular patterns in C++ or teaming up on a gamified study app in Flutter packed with quests, virtual pets, and smart AI features to keep things engaging. No major tech roles under my belt just yet, but I\'ve poured my energy into hands-on projects that show what I can do. Outside of coding, you\'ll catch me fishing or hiking in the beautiful outdoors, hanging with my family, dreaming up designs, building cool stuff, collaborating with others, and yeah, making new friends along the way. I\'m all about that creative energy and technical know how. Can\'t wait to join a team and make some magic happen!',
    
    'experience' => [
        [
            'title' => 'Assembly Line Worker',
            'company' => 'Manufacturing Company', // Update with actual company name if desired
            'location' => 'Warrensburg, NY',
            'period' => '2023 - October 2024',
            'responsibilities' => [
                'Thrived in a high-energy factory setting, assembling parts with precision and hitting production goals daily – sharpened my focus and attention to detail',
                'Teamed up to fix equipment snags and streamline processes, boosting my communication and quick-thinking skills',
                'Tracked inventory and quality checks accurately, learning the value of efficiency and reliability in any job'
            ]
        ]
    ],
    
    'education' => [
        [
            'degree' => 'Associate of Science in Software Development',
            'institution' => 'Full Sail University (Online)',
            'location' => 'Winter Park, FL',
            'year' => 'Expected November 2025',
            'gpa' => '3.8/4.0',
            'honors' => '',
            'relevant_courses' => [
                'Object-Oriented Programming',
                'Mobile Development',
                'Data Structures',
                'Software Design'
            ],
            'additional_info' => 'Planning to enroll immediately in Bachelor\'s in Computer Science with AI Concentration'
        ]
    ],
    
    'skills' => [
        'Programming Languages' => [
            'C++', 'Dart', 'Python'
        ],
        'Frameworks & Tools' => [
            'wxWidgets for desktop GUIs', 'Flutter for cross-platform mobile apps', 'Firebase for backend services'
        ],
        'Development Practices' => [
            'Git for version control', 'Unit Testing', 'Team collaboration on projects'
        ],
        'Other Technical Skills' => [
            'UI/UX Design', 'Gamification Elements', 'Basic AI Concepts'
        ],
        'Soft Skills' => [
            'Problem solving with a creative edge', 'Quick adapter from hands-on learning', 'Strong communicator who thrives on building connections'
        ]
    ],
    
    'projects' => [
        [
            'name' => 'Conway\'s Game of Life Simulator',
            'description' => 'Created an interactive desktop app that simulates cellular life on a dynamic grid, with customizable features like cell colors, grid visibility (including 10x10 bold lines), and boundary options (finite or toroidal for that wrap-around fun). Built the core logic using vectors for the game board, neighbor counting, and generation updates.',
            'technologies' => ['C++', 'wxWidgets'],
            'period' => 'June 2025 - October 2025',
            'highlights' => [
                'Added user-friendly touches like mouse click cell toggling',
                'HUD showing generations, living cells, and neighbor counts',
                'Options to show/hide grids for a cleaner view',
                'Handled painting, events, and settings integration for smooth experience'
            ]
        ],
        [
            'name' => 'StudyPals Mobile App',
            'description' => 'Collaborated with a team to develop a fun, gamified study platform that boosts productivity through daily quests, task management, virtual pets, and AI enhancements. Set up the Firebase backend myself, handling user authentication, real-time data syncing for quests and progress.',
            'technologies' => ['Flutter', 'Dart', 'Firebase'],
            'period' => 'July 2025 - October 2025',
            'highlights' => [
                'Pet System: earn candy from studying to play, dress, or furnish your buddy\'s space',
                'Quest List with progress bars, timers, and summaries',
                'Task List organized by today/week/month with priorities and tags',
                'AI System Test Screen for personalized learning and analytics',
                'Cross-platform compatibility for iOS and Android'
            ]
        ],
        [
            'name' => 'Calculator Application',
            'description' => 'Developed a desktop calculator supporting basic operations, trig functions (sin, cos, tan), and complex expressions with proper precedence using the Shunting Yard Algorithm. Used modular classes for button creation and processing.',
            'technologies' => ['C++', 'wxWidgets'],
            'period' => 'April 2025',
            'highlights' => [
                'Error handling for invalid inputs and division by zero',
                'Unit tests for reliability',
                'Git project management with branching for UI, events, and logic',
                'Support for trigonometric functions and complex expressions'
            ]
        ]
    ],
    
    'certifications' => [
        'Foundations of Cybersecurity, Google (via Coursera) - Completed May 2024',
        'Play It Safe: Manage Security Risks, Google (via Coursera) - Completed June 2024'
    ],
    
    'achievements' => [
        'Maintaining a 3.8 GPA while completing challenging coursework in Software Development',
        'Successfully collaborated on team projects involving complex mobile app development',
        'Self-taught Firebase backend integration and real-time data synchronization',
        'Implemented advanced algorithms like Shunting Yard for mathematical expression parsing'
    ],
    
    'languages' => [
        'English' => 'Native'
    ],
    
    'interests' => [
        'Fishing and hiking in the great outdoors',
        'Spending quality time with family',
        'Designing creative solutions',
        'Coding up new ideas',
        'Building projects from scratch',
        'Collaborating on teams',
        'Making friends and networking'
    ]
];
?>