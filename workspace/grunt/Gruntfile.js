module.exports = function(grunt){
    grunt.initConfig({
        concat: {
            options: {
                separator: '\n',
                sourceMap: true,

            },
            css: {
                src: [
                    '../css/**/*.css'
                ],
                dest: 'dist/style.css',
            },
            js: {
                src: [
                    '../js/**/*.js'
                ],
                dest: 'dist/app.js'
            }
        },
        cssmin: {
            options: {
                mergeIntoShorthands: false,
                roundingPrecision: -1
            },
            target: {
                files: {
                    '../../public/css/style.css': ['dist/style.css']
                }
            }
        },
        uglify: {
            minify: {
                options: {
                    sourceMap: true,
                },
                files: {
                    '../../public/js/app.min.js': ['dist/app.js']
                }
            }
        },
        copy: {
            jquery: {
                files: [
                     {
                         expand: true, 
                         flatten: true,
                         filter: 'isFile',
                         src: ['bower_components/jquery/dist/*'], 
                         dest: '../../public/js/jquery/'
                     },
                ],
            },
        },
        obfuscator: {
            options: {
                banner: '// obfuscated with grunt-contrib-obfuscator.\n',
                //debugProtection: true,
                //debugProtectionInterval: true,
                //domainLock: ['project.selfmade.lol']
            },
            task1: {
                options: {
                    // options for each sub task
                },
                files: {
                    '../../public/js/app.o.js': [
                        'dist/app.js',
                    ]
                }
            }
        },
        watch: {
            css: {
                files: [
                    '../css/**/*.css',
                ],
                tasks: ['concat:css', 'cssmin'],
                options: {
                    spawn: false,
                },
            },
            js: {
                files: [
                    '../js/**/*.js'
                ],
                tasks: ['concat:js', 'uglify', 'obfuscator'],
                options: {
                    spawn: false,
                },
            },
        },
    });
    
    grunt.loadNpmTasks('grunt-contrib-obfuscator');
    grunt.loadNpmTasks('grunt-contrib-copy');
    grunt.loadNpmTasks('grunt-contrib-cssmin');
    grunt.loadNpmTasks('grunt-contrib-watch');
    grunt.loadNpmTasks('grunt-contrib-concat');
    grunt.loadNpmTasks('grunt-contrib-uglify');
    grunt.registerTask('default', ['copy', 'concat', 'cssmin', 'uglify','obfuscator', 'watch']);
    grunt.registerTask('build', ['copy', 'concat', 'cssmin', 'uglify','obfuscator']);
}; 
